<?php

namespace App\Containers\AppSection\Profile\Actions;

use App\Containers\AppSection\Profile\Tasks\DeleteProfileTask;
use App\Containers\AppSection\Profile\UI\API\Requests\DeleteProfileRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class DeleteProfileAction extends ParentAction
{
    public function __construct(
        private readonly DeleteProfileTask $deleteProfileTask,
    ) {
    }

    public function run(DeleteProfileRequest $request): bool
    {
        return $this->deleteProfileTask->run($request->id);
    }
}
