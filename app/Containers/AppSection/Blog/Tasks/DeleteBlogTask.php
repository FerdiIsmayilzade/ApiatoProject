<?php

namespace App\Containers\AppSection\Blog\Tasks;

use App\Containers\AppSection\Blog\Data\Repositories\BlogRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class DeleteBlogTask extends ParentTask
{
    public function __construct(
        private readonly BlogRepository $repository,
    ) {
    }

    public function run($id): bool
    {
        return $this->repository->delete($id);
    }
}
