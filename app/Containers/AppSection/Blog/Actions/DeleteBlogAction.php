<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Tasks\DeleteBlogTask;
use App\Containers\AppSection\Blog\UI\API\Requests\DeleteBlogRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class DeleteBlogAction extends ParentAction
{
    public function __construct(
        private readonly DeleteBlogTask $deleteBlogTask,
    ) {
    }

    public function run(DeleteBlogRequest $request): bool
    {
        return $this->deleteBlogTask->run($request->id);
    }
}
