<?php

namespace App\Containers\AppSection\Chat\Tasks;

use App\Containers\AppSection\Chat\Models\Message;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class FindManageableMessageTask extends ParentTask
{
    public function __construct(private readonly FindConversationForParticipantTask $findConversation)
    {
    }

    public function run(int $conversationId, int $messageId, User $user): Message
    {
        $conversation = $this->findConversation->run($conversationId, (int) $user->getKey());
        $message = Message::query()
            ->with(['sender:id,name', 'conversation'])
            ->whereKey($messageId)
            ->where('conversation_id', $conversation->getKey())
            ->lockForUpdate()
            ->firstOrFail();

        abort_unless(
            (int) $message->sender_id === (int) $user->getKey() || $user->isSuperAdmin(),
            403,
            'You are not allowed to modify this message.',
        );

        return $message;
    }
}
