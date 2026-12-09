<?php

namespace App\Containers\AppSection\Project\UI\WEB\Controllers;

use App\Containers\AppSection\Project\Actions\FindProjectByIdAction;
use App\Containers\AppSection\Project\UI\WEB\Requests\FindProjectByIdRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class FindProjectByIdController extends WebController
{
    public function __invoke(FindProjectByIdRequest $request, FindProjectByIdAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
