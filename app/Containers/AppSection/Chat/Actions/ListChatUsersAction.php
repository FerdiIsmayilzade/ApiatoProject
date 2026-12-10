<?php

namespace App\Containers\AppSection\Chat\Actions;

use App\Containers\AppSection\Chat\Tasks\ListChatUsersTask;
use App\Ship\Parents\Actions\Action as ParentAction;
use Illuminate\Database\Eloquent\Collection;

final class ListChatUsersAction extends ParentAction
{
    public function __construct(private readonly ListChatUsersTask $task)
    {
    }

    public function run(int $currentUserId): Collection
    {
        return $this->task->run($currentUserId);
    }
}
