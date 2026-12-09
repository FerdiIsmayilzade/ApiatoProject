<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Models\Blog;
use App\Containers\AppSection\Blog\Tasks\FindBlogByIdTask;
use App\Containers\AppSection\Blog\UI\API\Requests\FindBlogByIdRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class FindBlogByIdAction extends ParentAction
{
    public function __construct(
        private readonly FindBlogByIdTask $findBlogByIdTask,
    ) {
    }

    public function run(FindBlogByIdRequest $request): Blog
    {
        return $this->findBlogByIdTask->run($request->id);
    }
}
