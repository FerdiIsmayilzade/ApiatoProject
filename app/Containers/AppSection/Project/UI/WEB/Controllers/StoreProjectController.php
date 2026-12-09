<?php

namespace App\Containers\AppSection\Project\UI\WEB\Controllers;

use App\Containers\AppSection\Project\Actions\CreateProjectAction;
use App\Containers\AppSection\Project\UI\WEB\Requests\StoreProjectRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class StoreProjectController extends WebController
{
    public function __invoke(StoreProjectRequest $request, CreateProjectAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
