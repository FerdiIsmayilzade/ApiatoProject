<?php

namespace App\Containers\AppSection\Profile\UI\WEB\Controllers;

use App\Containers\AppSection\Profile\Actions\DeleteProfileAction;
use App\Containers\AppSection\Profile\UI\WEB\Requests\DeleteProfileRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class DeleteProfileController extends WebController
{
    public function __invoke(DeleteProfileRequest $request, DeleteProfileAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
