<?php

use App\Containers\AppSection\TaskManagement\UI\WEB\Controllers\UpdateTaskManagementController;
use Illuminate\Support\Facades\Route;

Route::patch('tasks/{id}', UpdateTaskManagementController::class)
    ->middleware(['auth:web']);

