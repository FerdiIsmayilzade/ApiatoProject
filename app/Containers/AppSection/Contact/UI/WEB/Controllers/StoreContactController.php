<?php

namespace App\Containers\AppSection\Contact\UI\WEB\Controllers;

use App\Containers\AppSection\Contact\Actions\CreateContactAction;
use App\Containers\AppSection\Contact\UI\WEB\Requests\StoreContactRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class StoreContactController extends WebController
{
    public function __invoke(StoreContactRequest $request, CreateContactAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
