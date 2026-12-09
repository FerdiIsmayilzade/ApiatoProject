<?php

namespace App\Containers\AppSection\Resume\UI\WEB\Controllers;

use App\Containers\AppSection\Resume\UI\WEB\Requests\CreateResumeRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class CreateResumeController extends WebController
{
    public function __invoke(CreateResumeRequest $request): View
    {
        return view('placeholder');
    }
}
