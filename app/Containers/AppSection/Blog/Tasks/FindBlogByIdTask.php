<?php

namespace App\Containers\AppSection\Blog\Tasks;

use App\Containers\AppSection\Blog\Data\Repositories\BlogRepository;
use App\Containers\AppSection\Blog\Models\Blog;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class FindBlogByIdTask extends ParentTask
{
    public function __construct(
        private readonly BlogRepository $repository,
    ) {
    }

    public function run($id): Blog
    {
        return $this->repository->findOrFail($id);
    }
}
