<?php

namespace App\Containers\AppSection\Chat\Actions;

use App\Containers\AppSection\Chat\Data\Repositories\ConversationRepository;
use App\Containers\AppSection\Chat\Data\Repositories\MessageRepository;
use App\Containers\AppSection\Chat\Events\MessageSent;
use App\Containers\AppSection\Chat\Models\Message;
use App\Containers\AppSection\Chat\Tasks\FindConversationForParticipantTask;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Actions\Action as ParentAction;
use Illuminate\Support\Facades\DB;

final class SendMessageAction extends ParentAction
{
    public function __construct(
        private readonly FindConversationForParticipantTask $findConversation,
        private readonly ConversationRepository $conversations,
        private readonly MessageRepository $messages,
    ) {
    }

    public function run(User $sender, int $conversationId, string $body): Message
    {
        $conversation = $this->findConversation->run($conversationId, (int) $sender->getKey());
        $body = trim($body);

        abort_if($body === '', 422, 'Message text cannot be empty.');

        $message = DB::transaction(function () use ($conversation, $sender, $body): Message {
            $created = $this->messages->create([
                'conversation_id' => $conversation->getKey(),
                'sender_id' => $sender->getKey(),
                'body' => $body,
            ]);

            $this->conversations->update([
                'last_message_at' => $created->created_at,
            ], $conversation->getKey());

            return $created->load(['sender:id,name', 'conversation']);
        });

        event(new MessageSent($message));

        return $message;
    }
}
