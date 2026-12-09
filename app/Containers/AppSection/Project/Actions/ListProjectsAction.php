<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Tasks\ListProjectsTask;
use App\Containers\AppSection\Project\UI\API\Requests\ListProjectsRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class ListProjectsAction extends ParentAction
{
    public function __construct(
        private readonly ListProjectsTask $listProjectsTask,
    ) {
    }

    public function run(ListProjectsRequest $request): mixed
    {
        return $this->listProjectsTask->run();
    }
}
