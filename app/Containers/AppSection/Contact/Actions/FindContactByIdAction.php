<?php

namespace App\Containers\AppSection\Contact\Actions;

use App\Containers\AppSection\Contact\Models\Contact;
use App\Containers\AppSection\Contact\Tasks\FindContactByIdTask;
use App\Containers\AppSection\Contact\UI\API\Requests\FindContactByIdRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class FindContactByIdAction extends ParentAction
{
    public function __construct(
        private readonly FindContactByIdTask $findContactByIdTask,
    ) {
    }

    public function run(FindContactByIdRequest $request): Contact
    {
        return $this->findContactByIdTask->run($request->id);
    }
}
