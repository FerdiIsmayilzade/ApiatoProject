<?php

namespace App\Containers\AppSection\Resume\UI\WEB\Controllers;

use App\Containers\AppSection\Resume\Actions\ListResumesAction;
use App\Containers\AppSection\Resume\UI\WEB\Requests\ListResumesRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class ListResumesController extends WebController
{
    public function __invoke(ListResumesRequest $request, ListResumesAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
