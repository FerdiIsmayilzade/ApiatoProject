<?php

use App\Containers\AppSection\TaskManagement\UI\WEB\Controllers\FindTaskManagementByIdController;
use Illuminate\Support\Facades\Route;

Route::get('tasks/{id}', FindTaskManagementByIdController::class)
    ->middleware(['auth:web']);

