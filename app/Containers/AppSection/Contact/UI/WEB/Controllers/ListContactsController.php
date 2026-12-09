<?php

namespace App\Containers\AppSection\Contact\UI\WEB\Controllers;

use App\Containers\AppSection\Contact\Actions\ListContactsAction;
use App\Containers\AppSection\Contact\UI\WEB\Requests\ListContactsRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class ListContactsController extends WebController
{
    public function __invoke(ListContactsRequest $request, ListContactsAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
