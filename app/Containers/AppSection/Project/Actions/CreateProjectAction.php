<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Project\Tasks\CreateProjectTask;
use App\Containers\AppSection\Project\UI\API\Requests\CreateProjectRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class CreateProjectAction extends ParentAction
{
    public function __construct(
        private readonly CreateProjectTask $createProjectTask,
    ) {
    }

    public function run(CreateProjectRequest $request): Project
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->createProjectTask->run($data);
    }
}
