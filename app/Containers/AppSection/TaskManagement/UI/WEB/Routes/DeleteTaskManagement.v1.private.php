<?php

use App\Containers\AppSection\TaskManagement\UI\WEB\Controllers\DeleteTaskManagementController;
use Illuminate\Support\Facades\Route;

Route::delete('tasks/{id}', DeleteTaskManagementController::class)
    ->middleware(['auth:web']);

