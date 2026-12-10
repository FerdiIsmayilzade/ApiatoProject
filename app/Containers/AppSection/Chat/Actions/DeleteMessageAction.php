<?php

namespace App\Containers\AppSection\Chat\Actions;

use App\Containers\AppSection\Chat\Events\MessageDeleted;
use App\Containers\AppSection\Chat\Tasks\DeleteMessageTask;
use App\Containers\AppSection\Chat\Tasks\FindManageableMessageTask;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Actions\Action as ParentAction;
use Illuminate\Support\Facades\DB;

final class DeleteMessageAction extends ParentAction
{
    public function __construct(
        private readonly FindManageableMessageTask $findMessage,
        private readonly DeleteMessageTask $deleteMessage,
    ) {
    }

    public function run(User $user, int $conversationId, int $messageId): void
    {
        $deleted = DB::transaction(function () use ($user, $conversationId, $messageId): array {
            $message = $this->findMessage->run($conversationId, $messageId, $user);
            $identity = [(int) $message->getKey(), (int) $message->conversation_id];
            $this->deleteMessage->run($message);

            return $identity;
        });

        event(new MessageDeleted($deleted[0], $deleted[1]));
    }
}
