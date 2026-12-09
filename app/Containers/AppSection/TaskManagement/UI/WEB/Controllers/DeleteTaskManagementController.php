<?php

namespace App\Containers\AppSection\TaskManagement\UI\WEB\Controllers;

use App\Containers\AppSection\TaskManagement\Actions\DeleteTaskManagementAction;
use App\Containers\AppSection\TaskManagement\UI\WEB\Requests\DeleteTaskManagementRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class DeleteTaskManagementController extends WebController
{
    public function __invoke(DeleteTaskManagementRequest $request, DeleteTaskManagementAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
