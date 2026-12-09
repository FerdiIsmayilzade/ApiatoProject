<?php

namespace App\Containers\AppSection\Profile\Tasks;

use App\Containers\AppSection\Profile\Data\Repositories\ProfileRepository;
use App\Containers\AppSection\Profile\Models\Profile;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class FindProfileByIdTask extends ParentTask
{
    public function __construct(
        private readonly ProfileRepository $repository,
    ) {
    }

    public function run($id): Profile
    {
        return $this->repository->findOrFail($id);
    }
}
