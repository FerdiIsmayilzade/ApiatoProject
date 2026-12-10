<?php

namespace App\Containers\AppSection\Chat\Tasks;

use App\Containers\AppSection\Chat\Models\Message;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class DeleteMessageTask extends ParentTask
{
    public function run(Message $message): void
    {
        $conversation = $message->conversation;
        $message->delete();

        $conversation->forceFill([
            'last_message_at' => $conversation->messages()->latest('created_at')->latest('id')->value('created_at'),
        ])->save();
    }
}
