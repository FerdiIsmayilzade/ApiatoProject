<?php

namespace App\Containers\AppSection\Contact\Actions;

use App\Containers\AppSection\Contact\Tasks\DeleteContactTask;
use App\Containers\AppSection\Contact\UI\API\Requests\DeleteContactRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class DeleteContactAction extends ParentAction
{
    public function __construct(
        private readonly DeleteContactTask $deleteContactTask,
    ) {
    }

    public function run(DeleteContactRequest $request): bool
    {
        return $this->deleteContactTask->run($request->id);
    }
}
        