<?php

namespace App\Containers\AppSection\Chat\Tasks;

use App\Containers\AppSection\Chat\Models\Message;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class UpdateMessageTask extends ParentTask
{
    public function run(Message $message, string $body): Message
    {
        $message->body = trim($body);
        $message->save();

        return $message->fresh(['sender:id,name', 'conversation']);
    }
}
