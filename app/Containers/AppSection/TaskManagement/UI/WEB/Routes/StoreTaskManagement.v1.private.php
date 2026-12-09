<?php

use App\Containers\AppSection\TaskManagement\UI\WEB\Controllers\StoreTaskManagementController;
use Illuminate\Support\Facades\Route;

Route::post('tasks/store', StoreTaskManagementController::class)
    ->middleware(['auth:web']);

