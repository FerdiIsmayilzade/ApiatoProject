<?php

namespace App\Containers\AppSection\Profile\Actions;

use App\Containers\AppSection\Profile\Tasks\ListProfilesTask;
use App\Containers\AppSection\Profile\UI\API\Requests\ListProfilesRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class ListProfilesAction extends ParentAction
{
    public function __construct(
        private readonly ListProfilesTask $listProfilesTask,
    ) {
    }

    public function run(ListProfilesRequest $request): mixed
    {
        return $this->listProfilesTask->run();
    }
}
