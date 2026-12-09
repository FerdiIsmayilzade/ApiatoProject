<?php

namespace App\Containers\AppSection\Profile\Actions;

use App\Containers\AppSection\Profile\Models\Profile;
use App\Containers\AppSection\Profile\Tasks\FindProfileByIdTask;
use App\Containers\AppSection\Profile\UI\API\Requests\FindProfileByIdRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class FindProfileByIdAction extends ParentAction
{
    public function __construct(
        private readonly FindProfileByIdTask $findProfileByIdTask,
    ) {
    }

    public function run(FindProfileByIdRequest $request): Profile
    {
        return $this->findProfileByIdTask->run($request->id);
    }
}
