<?php

namespace App\Containers\AppSection\TaskManagement\Tasks;

use App\Containers\AppSection\TaskManagement\Data\Repositories\TaskManagementRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class DeleteTaskManagementTask extends ParentTask
{
    public function __construct(
        private readonly TaskManagementRepository $repository,
    ) {
    }

    public function run($id): bool
    {
        return $this->repository->delete($id);
    }
}
