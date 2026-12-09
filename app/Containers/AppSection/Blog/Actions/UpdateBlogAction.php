<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Models\Blog;
use App\Containers\AppSection\Blog\Tasks\UpdateBlogTask;
use App\Containers\AppSection\Blog\UI\API\Requests\UpdateBlogRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class UpdateBlogAction extends ParentAction
{
    public function __construct(
        private readonly UpdateBlogTask $updateBlogTask,
    ) {
    }

    public function run(UpdateBlogRequest $request): Blog
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->updateBlogTask->run($data, $request->id);
    }
}
