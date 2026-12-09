<?php

namespace App\Containers\AppSection\Contact\Tasks;

use App\Containers\AppSection\Contact\Data\Repositories\ContactRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class DeleteContactTask extends ParentTask
{
    public function __construct(
        private readonly ContactRepository $repository,
    ) {
    }

    public function run($id): bool
    {
        return $this->repository->delete($id);
    }
}
