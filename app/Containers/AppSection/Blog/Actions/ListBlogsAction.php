<?php

namespace App\Containers\AppSection\Blog\Actions;

use App\Containers\AppSection\Blog\Tasks\ListBlogsTask;
use App\Containers\AppSection\Blog\UI\API\Requests\ListBlogsRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class ListBlogsAction extends ParentAction
{
    public function __construct(
        private readonly ListBlogsTask $listBlogsTask,
    ) {
    }

    public function run(ListBlogsRequest $request): mixed
    {
        return $this->listBlogsTask->run();
    }
}
