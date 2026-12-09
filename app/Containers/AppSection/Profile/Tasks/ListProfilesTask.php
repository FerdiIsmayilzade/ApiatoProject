<?php

namespace App\Containers\AppSection\Profile\Tasks;

use App\Containers\AppSection\Profile\Data\Repositories\ProfileRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class ListProfilesTask extends ParentTask
{
    public function __construct(
        private readonly ProfileRepository $repository,
    ) {
    }

    public function run(): mixed
    {
        return $this->repository->addRequestCriteria()->paginate();
    }
}
