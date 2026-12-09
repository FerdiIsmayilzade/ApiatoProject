<?php
use App\Containers\AppSection\Project\UI\API\Controllers\ManageProjectController;
use App\Containers\AppSection\Blog\UI\API\Controllers\ManageBlogController;
use App\Containers\AppSection\Profile\UI\API\Controllers\ManageProfileController;
use App\Containers\AppSection\Resume\UI\API\Controllers\ManageResumeController;
use Illuminate\Support\Facades\Route;
Route::get('projects', [ManageProjectController::class, 'index']);
Route::get('projects/{id}', [ManageProjectController::class, 'show'])->whereNumber('id');
Route::get('blogs', [ManageBlogController::class, 'index']);
Route::get('blogs/{slug}', [ManageBlogController::class, 'show']);
Route::get('portfolio-profile', [ManageProfileController::class, 'index']);
Route::get('resume', [ManageResumeController::class, 'index']);
