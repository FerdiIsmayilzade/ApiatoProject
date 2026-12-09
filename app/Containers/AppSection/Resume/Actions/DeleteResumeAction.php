<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Tasks\DeleteResumeTask;
use App\Containers\AppSection\Resume\UI\API\Requests\DeleteResumeRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class DeleteResumeAction extends ParentAction
{
    public function __construct(
        private readonly DeleteResumeTask $deleteResumeTask,
    ) {
    }

    public function run(DeleteResumeRequest $request): bool
    {
        return $this->deleteResumeTask->run($request->id);
    }
}
