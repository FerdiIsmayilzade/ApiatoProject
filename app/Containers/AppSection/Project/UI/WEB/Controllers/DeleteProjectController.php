<?php

namespace App\Containers\AppSection\Project\UI\WEB\Controllers;

use App\Containers\AppSection\Project\Actions\DeleteProjectAction;
use App\Containers\AppSection\Project\UI\WEB\Requests\DeleteProjectRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class DeleteProjectController extends WebController
{
    public function __invoke(DeleteProjectRequest $request, DeleteProjectAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
