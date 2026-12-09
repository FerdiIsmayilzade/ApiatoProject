<?php

namespace App\Containers\AppSection\Contact\UI\WEB\Controllers;

use App\Containers\AppSection\Contact\Actions\FindContactByIdAction;
use App\Containers\AppSection\Contact\UI\WEB\Requests\FindContactByIdRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class FindContactByIdController extends WebController
{
    public function __invoke(FindContactByIdRequest $request, FindContactByIdAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
