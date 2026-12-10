<?php

namespace App\Containers\AppSection\Chat\Tests\Functional;

use App\Containers\AppSection\Chat\Events\MessageSent;
use App\Containers\AppSection\Chat\Events\MessageUpdated;
use App\Containers\AppSection\Chat\Events\MessageDeleted;
use App\Containers\AppSection\Chat\Jobs\SendMessageNotificationJob;
use App\Containers\AppSection\Chat\Listeners\DispatchMessageNotification;
use App\Containers\AppSection\Chat\Models\Conversation;
use App\Containers\AppSection\Chat\Models\Message;
use App\Containers\AppSection\Chat\Notifications\NewChatMessageNotification;
use App\Containers\AppSection\User\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Queue;
use Illuminate\Contracts\Events\Dispatcher;
use Tests\TestCase;

final class ChatFlowsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_authenticated_users_can_list_people_start_a_conversation_and_send_persistent_messages(): void
    {
        $sender = User::factory()->createOne(['name' => 'Avery Sender', 'email' => 'avery@example.test']);
        $recipient = User::factory()->createOne(['name' => 'Riley Recipient', 'email' => 'riley@example.test']);

        $this->get('/chat')->assertRedirect();
        $this->actingAs($sender, 'web');
        $this->get('/chat')->assertOk()->assertSee('Conversations')->assertSee('chat-message-input');

        $this->getJson('/chat/users')->assertOk()
            ->assertJsonFragment(['id' => $recipient->getKey(), 'name' => 'Riley Recipient'])
            ->assertJsonMissing(['id' => $sender->getKey()])
            ->assertDontSee('riley@example.test');

        $started = $this->postJson('/chat/conversations', ['recipient_id' => $recipient->getKey()])
            ->assertOk()
            ->assertJsonPath('conversation.participant.id', $recipient->getKey());
        $conversationId = $started->json('conversation.id');

        $this->postJson('/chat/conversations', ['recipient_id' => $sender->getKey()])->assertUnprocessable();

        $this->assertDatabaseHas('conversations', [
            'id' => $conversationId,
            'participant_one_id' => min($sender->getKey(), $recipient->getKey()),
            'participant_two_id' => max($sender->getKey(), $recipient->getKey()),
        ]);

        Event::fake([MessageSent::class]);
        $sent = $this->postJson("/chat/conversations/{$conversationId}/messages", ['body' => 'Hello from the chat.'])
            ->assertCreated()
            ->assertJsonPath('sender.id', $sender->getKey())
            ->assertJsonPath('body', 'Hello from the chat.');

        $this->assertDatabaseHas('messages', [
            'id' => $sent->json('id'),
            'conversation_id' => $conversationId,
            'sender_id' => $sender->getKey(),
            'body' => 'Hello from the chat.',
        ]);
        Event::assertDispatched(MessageSent::class, static fn (MessageSent $event): bool => (int) $event->message->conversation_id === (int) $conversationId);

        $this->getJson("/chat/conversations/{$conversationId}/messages")
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.body', 'Hello from the chat.');
        $this->getJson('/chat/conversations')->assertOk()->assertJsonPath('0.participant.id', $recipient->getKey());
        $this->postJson("/chat/conversations/{$conversationId}/messages", ['body' => " \t\n"])->assertUnprocessable();
    }

    public function test_users_cannot_read_or_subscribe_to_a_conversation_they_do_not_belong_to(): void
    {
        $first = User::factory()->createOne();
        $second = User::factory()->createOne();
        $outsider = User::factory()->createOne();
        $conversation = $this->createConversation($first, $second);
        $message = Message::query()->create([
            'conversation_id' => $conversation->getKey(),
            'sender_id' => $first->getKey(),
            'body' => 'Private content',
        ]);

        $this->actingAs($outsider, 'web')
            ->getJson("/chat/conversations/{$conversation->getKey()}/messages")
            ->assertNotFound();
        $this->postJson("/chat/conversations/{$conversation->getKey()}/messages", ['body' => 'Unauthorized send'])
            ->assertNotFound();
        $this->patchJson("/chat/conversations/{$conversation->getKey()}/messages/{$message->getKey()}", ['body' => 'Unauthorized edit'])
            ->assertNotFound();
        $this->deleteJson("/chat/conversations/{$conversation->getKey()}/messages/{$message->getKey()}")
            ->assertNotFound();

        $this->postJson('/broadcasting/auth', [
            'socket_id' => '12345.67890',
            'channel_name' => 'private-conversations.' . $conversation->getKey(),
        ])->assertForbidden();

        $this->assertDatabaseHas('messages', ['id' => $message->getKey(), 'body' => 'Private content']);
    }

    public function test_participants_can_authorize_private_channel_subscription(): void
    {
        $first = User::factory()->createOne();
        $second = User::factory()->createOne();
        $conversation = $this->createConversation($first, $second);

        $this->actingAs($first, 'web')->postJson('/broadcasting/auth', [
            'socket_id' => '12345.67890',
            'channel_name' => 'private-conversations.' . $conversation->getKey(),
        ])->assertOk()->assertJsonStructure(['auth']);
    }

    public function test_listener_dispatches_notification_job_and_job_uses_database_notification(): void
    {
        $sender = User::factory()->createOne(['name' => 'Morgan Sender']);
        $recipient = User::factory()->createOne(['name' => 'Jordan Recipient']);
        $conversation = $this->createConversation($sender, $recipient);
        $message = Message::query()->create([
            'conversation_id' => $conversation->getKey(),
            'sender_id' => $sender->getKey(),
            'body' => 'A queued notification test.',
        ])->load(['sender', 'conversation']);

        Queue::fake();
        self::assertTrue(app(Dispatcher::class)->hasListeners(MessageSent::class));
        app(DispatchMessageNotification::class)(new MessageSent($message));
        Queue::assertPushed(SendMessageNotificationJob::class, static fn (SendMessageNotificationJob $job): bool =>
            $job->messageId === $message->getKey() && $job->recipientId === $recipient->getKey());

        (new SendMessageNotificationJob((int) $message->getKey(), (int) $recipient->getKey()))->handle();
        $this->assertDatabaseHas('notifications', [
            'type' => NewChatMessageNotification::class,
            'notifiable_type' => $recipient->getMorphClass(),
            'notifiable_id' => $recipient->getKey(),
        ]);
    }

    public function test_message_payload_is_minimal_and_channel_is_private(): void
    {
        $sender = User::factory()->createOne(['name' => 'Casey']);
        $recipient = User::factory()->createOne();
        $conversation = $this->createConversation($sender, $recipient);
        $message = Message::query()->create([
            'conversation_id' => $conversation->getKey(),
            'sender_id' => $sender->getKey(),
            'body' => 'Only safe message fields.',
        ])->load('sender');
        $event = new MessageSent($message);

        self::assertSame('message.sent', $event->broadcastAs());
        self::assertSame('private-conversations.' . $conversation->getKey(), $event->broadcastOn()[0]->name);
        self::assertSame([
            'message' => [
                'id' => $message->getKey(),
                'conversation_id' => $conversation->getKey(),
                'sender' => ['id' => $sender->getKey(), 'name' => 'Casey'],
                'body' => 'Only safe message fields.',
                'created_at' => $message->created_at->toIso8601String(),
            ],
        ], $event->broadcastWith());
    }

    public function test_sender_can_edit_and_delete_message_and_broadcast_updates(): void
    {
        $sender = User::factory()->createOne();
        $recipient = User::factory()->createOne();
        $conversation = $this->createConversation($sender, $recipient);
        $message = Message::query()->create([
            'conversation_id' => $conversation->getKey(),
            'sender_id' => $sender->getKey(),
            'body' => 'Original message',
        ]);

        Event::fake([MessageUpdated::class, MessageDeleted::class]);
        $this->actingAs($sender, 'web')
            ->patchJson("/chat/conversations/{$conversation->getKey()}/messages/{$message->getKey()}", ['body' => ''])
            ->assertUnprocessable();
        $this->patchJson("/chat/conversations/{$conversation->getKey()}/messages/{$message->getKey()}", ['body' => str_repeat('x', 5001)])
            ->assertUnprocessable();
        $this->assertDatabaseHas('messages', ['id' => $message->getKey(), 'body' => 'Original message']);

        $this->patchJson("/chat/conversations/{$conversation->getKey()}/messages/{$message->getKey()}", ['body' => 'Edited message'])
            ->assertOk()
            ->assertJsonPath('id', $message->getKey())
            ->assertJsonPath('body', 'Edited message');

        $this->assertDatabaseHas('messages', ['id' => $message->getKey(), 'body' => 'Edited message']);
        Event::assertDispatched(MessageUpdated::class, static fn (MessageUpdated $event): bool =>
            $event->message->is($message)
            && $event->broadcastAs() === 'message.updated'
            && $event->broadcastOn()[0]->name === 'private-conversations.' . $conversation->getKey()
            && $event->broadcastWith()['message']['body'] === 'Edited message');

        $this->deleteJson("/chat/conversations/{$conversation->getKey()}/messages/{$message->getKey()}")
            ->assertNoContent();

        $this->assertDatabaseMissing('messages', ['id' => $message->getKey()]);
        Event::assertDispatched(MessageDeleted::class, static fn (MessageDeleted $event): bool =>
            $event->messageId === (int) $message->getKey()
            && $event->conversationId === (int) $conversation->getKey()
            && $event->broadcastAs() === 'message.deleted'
            && $event->broadcastOn()[0]->name === 'private-conversations.' . $conversation->getKey());
        self::assertNull($conversation->fresh()->last_message_at);
    }

    public function test_other_participant_cannot_edit_or_delete_a_message(): void
    {
        $sender = User::factory()->createOne();
        $recipient = User::factory()->createOne();
        $conversation = $this->createConversation($sender, $recipient);
        $message = Message::query()->create([
            'conversation_id' => $conversation->getKey(),
            'sender_id' => $sender->getKey(),
            'body' => 'Only the sender can change this',
        ]);

        $this->actingAs($recipient, 'web')
            ->patchJson("/chat/conversations/{$conversation->getKey()}/messages/{$message->getKey()}", ['body' => 'Attempted edit'])
            ->assertForbidden();
        $this->deleteJson("/chat/conversations/{$conversation->getKey()}/messages/{$message->getKey()}")
            ->assertForbidden();

        $this->assertDatabaseHas('messages', ['id' => $message->getKey(), 'body' => 'Only the sender can change this']);
    }

    public function test_super_admin_participant_can_manage_another_users_message(): void
    {
        $admin = User::factory()->superAdmin()->createOne();
        $sender = User::factory()->createOne();
        $conversation = $this->createConversation($admin, $sender);
        $message = Message::query()->create([
            'conversation_id' => $conversation->getKey(),
            'sender_id' => $sender->getKey(),
            'body' => 'Message for admin moderation',
        ]);

        $this->actingAs($admin, 'web')
            ->patchJson("/chat/conversations/{$conversation->getKey()}/messages/{$message->getKey()}", ['body' => 'Moderated message'])
            ->assertOk()
            ->assertJsonPath('body', 'Moderated message');
        $this->deleteJson("/chat/conversations/{$conversation->getKey()}/messages/{$message->getKey()}")
            ->assertNoContent();

        $this->assertDatabaseMissing('messages', ['id' => $message->getKey()]);
    }

    private function createConversation(User $first, User $second): Conversation
    {
        return Conversation::query()->create([
            'participant_one_id' => min($first->getKey(), $second->getKey()),
            'participant_two_id' => max($first->getKey(), $second->getKey()),
        ]);
    }
}
