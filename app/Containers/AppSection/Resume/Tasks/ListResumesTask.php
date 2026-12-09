<?php

namespace App\Containers\AppSection\Resume\Tasks;

use App\Containers\AppSection\Resume\Data\Repositories\ResumeRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class ListResumesTask extends ParentTask
{
    public function __construct(
        private readonly ResumeRepository $repository,
    ) {
    }

    public function run(): mixed
    {
        return $this->repository->addRequestCriteria()->paginate();
    }
}
