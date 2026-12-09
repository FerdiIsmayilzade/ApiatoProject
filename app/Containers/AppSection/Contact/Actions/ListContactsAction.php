<?php

namespace App\Containers\AppSection\Contact\Actions;

use App\Containers\AppSection\Contact\Tasks\ListContactsTask;
use App\Containers\AppSection\Contact\UI\API\Requests\ListContactsRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class ListContactsAction extends ParentAction
{
    public function __construct(
        private readonly ListContactsTask $listContactsTask,
    ) {
    }

    public function run(ListContactsRequest $request): mixed
    {
        return $this->listContactsTask->run();
    }
}
