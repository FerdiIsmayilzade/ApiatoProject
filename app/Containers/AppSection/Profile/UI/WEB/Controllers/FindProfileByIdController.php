<?php

namespace App\Containers\AppSection\Profile\UI\WEB\Controllers;

use App\Containers\AppSection\Profile\Actions\FindProfileByIdAction;
use App\Containers\AppSection\Profile\UI\WEB\Requests\FindProfileByIdRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class FindProfileByIdController extends WebController
{
    public function __invoke(FindProfileByIdRequest $request, FindProfileByIdAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
