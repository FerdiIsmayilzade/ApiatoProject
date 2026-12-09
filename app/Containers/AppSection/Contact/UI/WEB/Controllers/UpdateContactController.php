<?php

namespace App\Containers\AppSection\Contact\UI\WEB\Controllers;

use App\Containers\AppSection\Contact\Actions\UpdateContactAction;
use App\Containers\AppSection\Contact\UI\WEB\Requests\UpdateContactRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class UpdateContactController extends WebController
{
    public function __invoke(UpdateContactRequest $request, UpdateContactAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
