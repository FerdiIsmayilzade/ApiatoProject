<?php

namespace App\Containers\AppSection\Project\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Project\Actions\UpdateProjectAction;
use App\Containers\AppSection\Project\UI\API\Requests\UpdateProjectRequest;
use App\Containers\AppSection\Project\UI\API\Transformers\ProjectTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class UpdateProjectController extends ApiController
{
    public function __invoke(UpdateProjectRequest $request, UpdateProjectAction $action): JsonResponse
    {
        $project = $action->run($request);

        return Response::create($project, ProjectTransformer::class)->ok();
    }
}
