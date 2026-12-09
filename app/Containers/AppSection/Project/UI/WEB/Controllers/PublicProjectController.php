<?php

namespace App\Containers\AppSection\Project\UI\WEB\Controllers;

use App\Containers\AppSection\Project\Data\Repositories\ProjectRepository;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Contracts\View\View;

final class PublicProjectController extends WebController
{
    public function show(string $slug, ProjectRepository $projects): View
    {
        return view('appSection@project::project-show', [
            'project' => $projects->findSlug($slug),
        ]);
    }
}
