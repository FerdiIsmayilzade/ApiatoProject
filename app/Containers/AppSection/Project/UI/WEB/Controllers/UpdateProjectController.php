<?php

namespace App\Containers\AppSection\Project\UI\WEB\Controllers;

use App\Containers\AppSection\Project\Actions\UpdateProjectAction;
use App\Containers\AppSection\Project\UI\WEB\Requests\UpdateProjectRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class UpdateProjectController extends WebController
{
    public function __invoke(UpdateProjectRequest $request, UpdateProjectAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
