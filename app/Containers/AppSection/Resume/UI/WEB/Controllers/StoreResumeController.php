<?php

namespace App\Containers\AppSection\Resume\UI\WEB\Controllers;

use App\Containers\AppSection\Resume\Actions\CreateResumeAction;
use App\Containers\AppSection\Resume\UI\WEB\Requests\StoreResumeRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class StoreResumeController extends WebController
{
    public function __invoke(StoreResumeRequest $request, CreateResumeAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
