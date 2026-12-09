<?php

namespace App\Containers\AppSection\Resume\Tasks;

use App\Containers\AppSection\Resume\Data\Repositories\ResumeRepository;
use App\Containers\AppSection\Resume\Models\Resume;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class CreateResumeTask extends ParentTask
{
    public function __construct(
        private readonly ResumeRepository $repository,
    ) {
    }

    public function run(array $data): Resume
    {
        return $this->repository->create($data);
    }
}
