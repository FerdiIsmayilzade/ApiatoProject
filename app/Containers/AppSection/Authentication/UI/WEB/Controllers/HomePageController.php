<?php

namespace App\Containers\AppSection\Authentication\UI\WEB\Controllers;

use App\Ship\Parents\Controllers\WebController;
use App\Containers\AppSection\Project\Data\Repositories\ProjectRepository;
use App\Containers\AppSection\Blog\Data\Repositories\BlogRepository;
use App\Containers\AppSection\Profile\Data\Repositories\ProfileRepository;
use App\Containers\AppSection\Resume\Data\Repositories\ResumeRepository;
use Illuminate\Contracts\View\View;

final class HomePageController extends WebController
{
    public function __invoke(ProjectRepository $projects, BlogRepository $blogs, ProfileRepository $profiles, ResumeRepository $resume): View
    {
        return view('appSection@authentication::home', [
            'projects' => $projects->listing(true)->getCollection()->take(6),
            'posts' => $blogs->listing(true)->getCollection()->take(3),
            'profile' => $profiles->active(),
            'resume' => $resume->listing(true),
        ]);
    }
}
