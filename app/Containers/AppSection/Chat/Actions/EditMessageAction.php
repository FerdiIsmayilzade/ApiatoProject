<?php

namespace App\Containers\AppSection\Chat\Actions;

use App\Containers\AppSection\Chat\Events\MessageUpdated;
use App\Containers\AppSection\Chat\Models\Message;
use App\Containers\AppSection\Chat\Tasks\FindManageableMessageTask;
use App\Containers\AppSection\Chat\Tasks\UpdateMessageTask;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Actions\Action as ParentAction;
use Illuminate\Support\Facades\DB;

final class EditMessageAction extends ParentAction
{
    public function __construct(
        private readonly FindManageableMessageTask $findMessage,
        private readonly UpdateMessageTask $updateMessage,
    ) {
    }

    public function run(User $user, int $conversationId, int $messageId, string $body): Message
    {
        $updated = DB::transaction(function () use ($user, $conversationId, $messageId, $body): Message {
            $message = $this->findMessage->run($conversationId, $messageId, $user);

            return $this->updateMessage->run($message, $body);
        });

        event(new MessageUpdated($updated));

        return $updated;
    }
}
