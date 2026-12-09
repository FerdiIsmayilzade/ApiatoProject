<?php

namespace App\Containers\AppSection\TaskManagement\UI\WEB\Controllers;

use App\Containers\AppSection\TaskManagement\Actions\ListTaskManagementsAction;
use App\Containers\AppSection\TaskManagement\UI\WEB\Requests\ListTaskManagementsRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class ListTaskManagementsController extends WebController
{
    public function __invoke(ListTaskManagementsRequest $request, ListTaskManagementsAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
