<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Project\Tasks\UpdateProjectTask;
use App\Containers\AppSection\Project\UI\API\Requests\UpdateProjectRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class UpdateProjectAction extends ParentAction
{
    public function __construct(
        private readonly UpdateProjectTask $updateProjectTask,
    ) {
    }

    public function run(UpdateProjectRequest $request): Project
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->updateProjectTask->run($data, $request->id);
    }
}
