<?php

namespace App\Containers\AppSection\Profile\UI\WEB\Controllers;

use App\Containers\AppSection\Profile\UI\WEB\Requests\CreateProfileRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class CreateProfileController extends WebController
{
    public function __invoke(CreateProfileRequest $request): View
    {
        return view('placeholder');
    }
}
