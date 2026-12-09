<?php

namespace App\Containers\AppSection\Project\UI\WEB\Controllers;

use App\Containers\AppSection\Project\Actions\ListProjectsAction;
use App\Containers\AppSection\Project\UI\WEB\Requests\ListProjectsRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class ListProjectsController extends WebController
{
    public function __invoke(ListProjectsRequest $request, ListProjectsAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
