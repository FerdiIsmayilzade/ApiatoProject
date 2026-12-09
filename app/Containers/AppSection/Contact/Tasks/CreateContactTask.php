<?php

namespace App\Containers\AppSection\Contact\Tasks;

use App\Containers\AppSection\Contact\Data\Repositories\ContactRepository;
use App\Containers\AppSection\Contact\Models\Contact;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class CreateContactTask extends ParentTask
{
    public function __construct(
        private readonly ContactRepository $repository,
    ) {
    }

    public function run(array $data): Contact
    {
        return $this->repository->create($data);
    }
}
