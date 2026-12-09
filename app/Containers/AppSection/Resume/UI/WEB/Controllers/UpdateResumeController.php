<?php

namespace App\Containers\AppSection\Resume\UI\WEB\Controllers;

use App\Containers\AppSection\Resume\Actions\UpdateResumeAction;
use App\Containers\AppSection\Resume\UI\WEB\Requests\UpdateResumeRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class UpdateResumeController extends WebController
{
    public function __invoke(UpdateResumeRequest $request, UpdateResumeAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
