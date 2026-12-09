<?php

namespace App\Containers\AppSection\Resume\UI\WEB\Controllers;

use App\Containers\AppSection\Resume\UI\WEB\Requests\EditResumeRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class EditResumeController extends WebController
{
    public function __invoke(EditResumeRequest $request): View
    {
        return view('placeholder');
    }
}
