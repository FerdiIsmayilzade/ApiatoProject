<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Project\Tasks\FindProjectByIdTask;
use App\Containers\AppSection\Project\UI\API\Requests\FindProjectByIdRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class FindProjectByIdAction extends ParentAction
{
    public function __construct(
        private readonly FindProjectByIdTask $findProjectByIdTask,
    ) {
    }

    public function run(FindProjectByIdRequest $request): Project
    {
        return $this->findProjectByIdTask->run($request->id);
    }
}
