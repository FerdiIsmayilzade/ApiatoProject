<?php

use App\Containers\AppSection\TaskManagement\UI\WEB\Controllers\ListTaskManagementsController;
use Illuminate\Support\Facades\Route;

Route::get('tasks', ListTaskManagementsController::class)
    ->middleware(['auth:web']);

