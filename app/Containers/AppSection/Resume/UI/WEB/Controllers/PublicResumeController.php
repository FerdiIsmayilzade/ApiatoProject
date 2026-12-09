<?php

namespace App\Containers\AppSection\Resume\UI\WEB\Controllers;

use App\Containers\AppSection\Resume\Tasks\BuildResumeDataTask;
use App\Ship\Parents\Controllers\WebController;
use Illuminate\Contracts\View\View;

final class PublicResumeController extends WebController
{
    public function __invoke(BuildResumeDataTask $resumeData): View
    {
        return view('appSection@authentication::resume', $resumeData->run());
    }
}
