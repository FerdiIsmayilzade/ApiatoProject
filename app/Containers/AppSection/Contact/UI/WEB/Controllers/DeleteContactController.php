<?php

namespace App\Containers\AppSection\Contact\UI\WEB\Controllers;

use App\Containers\AppSection\Contact\Actions\DeleteContactAction;
use App\Containers\AppSection\Contact\UI\WEB\Requests\DeleteContactRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Http\RedirectResponse;

final class DeleteContactController extends WebController
{
    public function __invoke(DeleteContactRequest $request, DeleteContactAction $action): RedirectResponse
    {
        $action->run($request);

        return back();
    }
}
