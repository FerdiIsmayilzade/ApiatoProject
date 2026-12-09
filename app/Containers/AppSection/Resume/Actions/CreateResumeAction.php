<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Models\Resume;
use App\Containers\AppSection\Resume\Tasks\CreateResumeTask;
use App\Containers\AppSection\Resume\UI\API\Requests\CreateResumeRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class CreateResumeAction extends ParentAction
{
    public function __construct(
        private readonly CreateResumeTask $createResumeTask,
    ) {
    }

    public function run(CreateResumeRequest $request): Resume
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->createResumeTask->run($data);
    }
}
