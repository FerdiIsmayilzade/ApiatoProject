<?php

namespace App\Containers\AppSection\Contact\UI\WEB\Controllers;

use App\Containers\AppSection\Contact\UI\WEB\Requests\CreateContactRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class CreateContactController extends WebController
{
    public function __invoke(CreateContactRequest $request): View
    {
        return view('placeholder');
    }
}
