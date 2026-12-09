<?php

namespace App\Containers\AppSection\Profile\UI\WEB\Controllers;

use App\Containers\AppSection\Profile\Actions\ListProfilesAction;
use App\Containers\AppSection\Profile\UI\WEB\Requests\ListProfilesRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class ListProfilesController extends WebController
{
    public function __invoke(ListProfilesRequest $request, ListProfilesAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
