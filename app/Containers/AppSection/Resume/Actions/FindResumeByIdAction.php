<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Resume;
use App\Containers\AppSection\Resume\Tasks\FindResumeByIdTask;
use App\Containers\AppSection\Resume\UI\API\Requests\FindResumeByIdRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class FindResumeByIdAction extends ParentAction
{
    public function __construct(
        private readonly FindResumeByIdTask $findResumeByIdTask,
    ) {
    }

    public function run(FindResumeByIdRequest $request): Resume
    {
        return $this->findResumeByIdTask->run($request->id);
    }
}
