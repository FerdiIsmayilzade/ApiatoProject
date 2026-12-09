<?php

namespace App\Containers\AppSection\TaskManagement\UI\WEB\Controllers;

use App\Containers\AppSection\TaskManagement\UI\WEB\Requests\CreateTaskManagementRequest;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\View\View;

final class CreateTaskManagementController extends WebController
{
    public function __invoke(CreateTaskManagementRequest $request): View
    {
        return view('placeholder');
    }
}
