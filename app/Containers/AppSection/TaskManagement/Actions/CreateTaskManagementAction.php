<?php

namespace App\Containers\AppSection\TaskManagement\Actions;

use App\Containers\AppSection\TaskManagement\Tasks\CreateTaskManagementTask;
use App\Containers\AppSection\TaskManagement\Models\Task;

final class CreateTaskManagementAction
{
    public function __construct(
        private readonly CreateTaskManagementTask $task,
    ) {
    }

    public function run(array $data): Task
    {
        return $this->task->run($data);
    }
}