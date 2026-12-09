<?php

namespace App\Containers\AppSection\TaskManagement\UI\WEB\Controllers;

use App\Containers\AppSection\TaskManagement\Actions\UpdateTaskManagementAction;
use App\Containers\AppSection\TaskManagement\UI\WEB\Requests\UpdateTaskManagementRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class UpdateTaskManagementController extends WebController
{
    public function __invoke(UpdateTaskManagementRequest $request, UpdateTaskManagementAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
