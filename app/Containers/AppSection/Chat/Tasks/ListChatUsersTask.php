<?php

namespace App\Containers\AppSection\Chat\Tasks;

use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Tasks\Task as ParentTask;
use Illuminate\Database\Eloquent\Collection;

final class ListChatUsersTask extends ParentTask
{
    public function run(int $currentUserId): Collection
    {
        return User::query()
            ->select(['id', 'name'])
            ->where('id', '<>', $currentUserId)
            ->orderBy('name')
            ->get();
    }
}
