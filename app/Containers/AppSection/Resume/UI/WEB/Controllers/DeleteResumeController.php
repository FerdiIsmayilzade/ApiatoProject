<?php

namespace App\Containers\AppSection\Resume\UI\WEB\Controllers;

use App\Containers\AppSection\Resume\Actions\DeleteResumeAction;
use App\Containers\AppSection\Resume\UI\WEB\Requests\DeleteResumeRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class DeleteResumeController extends WebController
{
    public function __invoke(DeleteResumeRequest $request, DeleteResumeAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
