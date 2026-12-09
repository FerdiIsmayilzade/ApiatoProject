<?php

namespace App\Containers\AppSection\TaskManagement\Actions;

use App\Containers\AppSection\TaskManagement\Tasks\ListTaskManagementsTask;
use App\Containers\AppSection\TaskManagement\UI\API\Requests\ListTaskManagementsRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class ListTaskManagementsAction extends ParentAction
{
    public function __construct(
        private readonly ListTaskManagementsTask $listTaskManagementsTask,
    ) {
    }

    public function run(ListTaskManagementsRequest $request): mixed
    {
        return $this->listTaskManagementsTask->run();
    }
}
