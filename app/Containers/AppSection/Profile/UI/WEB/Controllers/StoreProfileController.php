<?php

namespace App\Containers\AppSection\Profile\UI\WEB\Controllers;

use App\Containers\AppSection\Profile\Actions\CreateProfileAction;
use App\Containers\AppSection\Profile\UI\WEB\Requests\StoreProfileRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class StoreProfileController extends WebController
{
    public function __invoke(StoreProfileRequest $request, CreateProfileAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
