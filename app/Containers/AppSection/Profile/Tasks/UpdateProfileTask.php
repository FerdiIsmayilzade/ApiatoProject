<?php

namespace App\Containers\AppSection\Profile\Tasks;

use App\Containers\AppSection\Profile\Data\Repositories\ProfileRepository;
use App\Containers\AppSection\Profile\Models\Profile;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class UpdateProfileTask extends ParentTask
{
    public function __construct(
        private readonly ProfileRepository $repository,
    ) {
    }

    public function run(array $data, $id): Profile
    {
        return $this->repository->update($data, $id);
    }
}
