<?php

namespace App\Containers\AppSection\Profile\UI\WEB\Controllers;

use App\Containers\AppSection\Profile\Actions\UpdateProfileAction;
use App\Containers\AppSection\Profile\UI\WEB\Requests\UpdateProfileRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class UpdateProfileController extends WebController
{
    public function __invoke(UpdateProfileRequest $request, UpdateProfileAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
