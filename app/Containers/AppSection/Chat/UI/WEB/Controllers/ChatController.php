<?php

namespace App\Containers\AppSection\Chat\UI\WEB\Controllers;

use App\Containers\AppSection\Chat\Actions\ListChatUsersAction;
use App\Containers\AppSection\Chat\Actions\ListConversationsAction;
use App\Containers\AppSection\Chat\Actions\ListMessagesAction;
use App\Containers\AppSection\Chat\Actions\DeleteMessageAction;
use App\Containers\AppSection\Chat\Actions\EditMessageAction;
use App\Containers\AppSection\Chat\Actions\SendMessageAction;
use App\Containers\AppSection\Chat\Actions\StartConversationAction;
use App\Containers\AppSection\Chat\Models\Conversation;
use App\Containers\AppSection\Chat\Models\Message;
use App\Containers\AppSection\Chat\UI\WEB\Requests\SendMessageRequest;
use App\Containers\AppSection\Chat\UI\WEB\Requests\EditMessageRequest;
use App\Containers\AppSection\Chat\UI\WEB\Requests\StartConversationRequest;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\JsonResponse;

final class ChatController extends WebController
{
    public function users(ListChatUsersAction $action): JsonResponse
    {
        $userId = (int) auth('web')->id();

        return response()->json($action->run($userId)->map(static fn (User $user): array => [
            'id' => $user->getKey(),
            'name' => $user->name ?: 'User ' . $user->getKey(),
        ])->values());
    }

    public function conversations(ListConversationsAction $action): JsonResponse
    {
        $userId = (int) auth('web')->id();

        return response()->json($action->run($userId)->map(fn (Conversation $conversation): array => [
            'id' => $conversation->getKey(),
            'participant' => $this->participantData($conversation->otherParticipant($userId)),
            'last_message' => $conversation->messages->first()?->body,
            'last_message_at' => $conversation->last_message_at?->toIso8601String(),
        ])->values());
    }

    public function start(StartConversationRequest $request, StartConversationAction $action): JsonResponse
    {
        $conversation = $action->run((int) auth('web')->id(), (int) $request->validated('recipient_id'));

        return response()->json([
            'conversation' => [
                'id' => $conversation->getKey(),
                'participant' => $this->participantData($conversation->otherParticipant((int) auth('web')->id())),
            ],
        ], 200);
    }

    public function messages(int $conversation, ListMessagesAction $action): JsonResponse
    {
        $messages = $action->run($conversation, (int) auth('web')->id());

        return response()->json($messages->map(fn (Message $message): array => $this->messageData($message))->values());
    }

    public function send(int $conversation, SendMessageRequest $request, SendMessageAction $action): JsonResponse
    {
        $message = $action->run(auth('web')->user(), $conversation, $request->validated('body'));

        return response()->json($this->messageData($message), 201);
    }

    public function update(int $conversation, int $message, EditMessageRequest $request, EditMessageAction $action): JsonResponse
    {
        $updated = $action->run(auth('web')->user(), $conversation, $message, $request->validated('body'));

        return response()->json($this->messageData($updated));
    }

    public function destroy(int $conversation, int $message, DeleteMessageAction $action): JsonResponse
    {
        $action->run(auth('web')->user(), $conversation, $message);

        return response()->json(null, 204);
    }

    private function participantData(User $user): array
    {
        return ['id' => $user->getKey(), 'name' => $user->name ?: 'User ' . $user->getKey()];
    }

    private function messageData(Message $message): array
    {
        return [
            'id' => $message->getKey(),
            'conversation_id' => $message->conversation_id,
            'sender' => $this->participantData($message->sender),
            'body' => $message->body,
            'created_at' => $message->created_at?->toIso8601String(),
            'updated_at' => $message->updated_at?->toIso8601String(),
        ];
    }
}
