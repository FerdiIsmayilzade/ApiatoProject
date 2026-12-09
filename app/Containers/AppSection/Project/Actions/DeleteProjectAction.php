<?php

namespace App\Containers\AppSection\Project\Actions;

use App\Containers\AppSection\Project\Tasks\DeleteProjectTask;
use App\Containers\AppSection\Project\UI\API\Requests\DeleteProjectRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class DeleteProjectAction extends ParentAction
{
    public function __construct(
        private readonly DeleteProjectTask $deleteProjectTask,
    ) {
    }

    public function run(DeleteProjectRequest $request): bool
    {
        return $this->deleteProjectTask->run($request->id);
    }
}
