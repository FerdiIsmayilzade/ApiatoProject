<?php

namespace App\Containers\AppSection\Project\UI\WEB\Controllers;

use App\Containers\AppSection\Project\UI\WEB\Requests\CreateProjectRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class CreateProjectController extends WebController
{
    public function __invoke(CreateProjectRequest $request): View
    {
        return view('placeholder');
    }
}
