<?php

namespace App\Containers\AppSection\Chat\Actions;

use App\Containers\AppSection\Chat\Models\Conversation;
use App\Containers\AppSection\Chat\Tasks\StartConversationTask;
use App\Ship\Parents\Actions\Action as ParentAction;

final class StartConversationAction extends ParentAction
{
    public function __construct(private readonly StartConversationTask $task)
    {
    }

    public function run(int $firstUserId, int $secondUserId): Conversation
    {
        return $this->task->run($firstUserId, $secondUserId);
    }
}
