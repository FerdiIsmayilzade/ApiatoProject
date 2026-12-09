<?php

namespace App\Containers\AppSection\TaskManagement\Data\Repositories;

use App\Containers\AppSection\TaskManagement\Models\Task;
use App\Ship\Parents\Repositories\Repository as ParentRepository;

final class TaskManagementRepository extends ParentRepository
{
    protected $fieldSearchable = [
        'id' => '=',
        'user_id' => '=',
        'title' => 'like',
        'is_completed' => '=',
    ];

    public function model(): string
    {
        return Task::class;
    }
}
