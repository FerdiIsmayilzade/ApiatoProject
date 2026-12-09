<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Models\Blog;
use App\Containers\AppSection\Blog\Tasks\CreateBlogTask;
use App\Containers\AppSection\Blog\UI\API\Requests\CreateBlogRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class CreateBlogAction extends ParentAction
{
    public function __construct(
        private readonly CreateBlogTask $createBlogTask,
    ) {
    }

    public function run(CreateBlogRequest $request): Blog
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->createBlogTask->run($data);
    }
}
