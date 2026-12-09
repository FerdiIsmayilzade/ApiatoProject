<?php

namespace App\Containers\AppSection\Profile\UI\WEB\Controllers;

use App\Containers\AppSection\Profile\UI\WEB\Requests\EditProfileRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class EditProfileController extends WebController
{
    public function __invoke(EditProfileRequest $request): View
    {
        return view('placeholder');
    }
}
