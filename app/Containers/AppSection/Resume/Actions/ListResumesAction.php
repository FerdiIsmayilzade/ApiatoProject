<?php

namespace App\Containers\AppSection\Resume\Actions;

use App\Containers\AppSection\Resume\Tasks\ListResumesTask;
use App\Containers\AppSection\Resume\UI\API\Requests\ListResumesRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class ListResumesAction extends ParentAction
{
    public function __construct(
        private readonly ListResumesTask $listResumesTask,
    ) {
    }

    public function run(ListResumesRequest $request): mixed
    {
        return $this->listResumesTask->run();
    }
}
