<?php

namespace App\Containers\AppSection\Resume\UI\WEB\Controllers;

use App\Containers\AppSection\Resume\Actions\FindResumeByIdAction;
use App\Containers\AppSection\Resume\UI\WEB\Requests\FindResumeByIdRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class FindResumeByIdController extends WebController
{
    public function __invoke(FindResumeByIdRequest $request, FindResumeByIdAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
