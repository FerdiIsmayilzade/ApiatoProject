<?php

namespace App\Containers\AppSection\TaskManagement\UI\WEB\Controllers;

use App\Containers\AppSection\TaskManagement\UI\WEB\Requests\EditTaskManagementRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class EditTaskManagementController extends WebController
{
    public function __invoke(EditTaskManagementRequest $request): View
    {
        return view('placeholder');
    }
}
