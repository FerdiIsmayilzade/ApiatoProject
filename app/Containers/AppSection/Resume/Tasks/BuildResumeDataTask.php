<?php

namespace App\Containers\AppSection\Resume\Tasks;

use App\Containers\AppSection\Profile\Data\Repositories\ProfileRepository;
use App\Containers\AppSection\Project\Data\Repositories\ProjectRepository;
use App\Containers\AppSection\Resume\Data\Repositories\ResumeRepository;
use App\Ship\Parents\Tasks\Task as ParentTask;

final class BuildResumeDataTask extends ParentTask
{
    public function __construct(
        private readonly ProfileRepository $profiles,
        private readonly ResumeRepository $resume,
        private readonly ProjectRepository $projects,
    ) {
    }

    /** @return array{profile: mixed, items: \Illuminate\Support\Collection, projects: \Illuminate\Support\Collection} */
    public function run(): array
    {
        return [
            'profile' => $this->profiles->active(),
            'items' => $this->resume->listing(true)->getCollection(),
            'projects' => $this->projects->listing(true)->getCollection(),
        ];
    }
}
