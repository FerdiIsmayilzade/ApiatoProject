<?php

namespace App\Containers\AppSection\Resume\Tasks;

use App\Containers\AppSection\Resume\Data\Repositories\ResumeRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class DeleteResumeTask extends ParentTask
{
    public function __construct(
        private readonly ResumeRepository $repository,
    ) {
    }

    public function run($id): bool
    {
        return $this->repository->delete($id);
    }
}
