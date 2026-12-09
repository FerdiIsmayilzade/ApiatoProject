<?php

namespace App\Containers\AppSection\Contact\UI\WEB\Controllers;

use App\Containers\AppSection\Contact\UI\WEB\Requests\EditContactRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class EditContactController extends WebController
{
    public function __invoke(EditContactRequest $request): View
    {
        return view('placeholder');
    }
}
