<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Resume;
use App\Containers\AppSection\Resume\Tasks\UpdateResumeTask;
use App\Containers\AppSection\Resume\UI\API\Requests\UpdateResumeRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class UpdateResumeAction extends ParentAction
{
    public function __construct(
        private readonly UpdateResumeTask $updateResumeTask,
    ) {
    }

    public function run(UpdateResumeRequest $request): Resume
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->updateResumeTask->run($data, $request->id);
    }
}
