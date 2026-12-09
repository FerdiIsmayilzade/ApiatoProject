<?php

namespace App\Containers\AppSection\TaskManagement\UI\WEB\Controllers;

use App\Containers\AppSection\TaskManagement\Actions\FindTaskManagementByIdAction;
use App\Containers\AppSection\TaskManagement\UI\WEB\Requests\FindTaskManagementByIdRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class FindTaskManagementByIdController extends WebController
{
    public function __invoke(FindTaskManagementByIdRequest $request, FindTaskManagementByIdAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
