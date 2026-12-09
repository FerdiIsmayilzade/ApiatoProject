<?php

namespace App\Containers\AppSection\Project\UI\WEB\Controllers;

use App\Containers\AppSection\Project\UI\WEB\Requests\EditProjectRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class EditProjectController extends WebController
{
    public function __invoke(EditProjectRequest $request): View
    {
        return view('placeholder');
    }
}
