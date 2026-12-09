<?php

namespace App\Containers\AppSection\TaskManagement\UI\WEB\Controllers;

use App\Containers\AppSection\TaskManagement\Actions\CreateTaskManagementAction;
use App\Containers\AppSection\TaskManagement\UI\WEB\Requests\StoreTaskManagementRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class StoreTaskManagementController extends WebController
{
    public function __invoke(StoreTaskManagementRequest $request, CreateTaskManagementAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
