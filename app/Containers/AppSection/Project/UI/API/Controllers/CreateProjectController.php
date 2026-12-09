<?php

namespace App\Containers\AppSection\Project\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Project\Actions\CreateProjectAction;
use App\Containers\AppSection\Project\UI\API\Requests\CreateProjectRequest;
use App\Containers\AppSection\Project\UI\API\Transformers\ProjectTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class CreateProjectController extends ApiController
{
    public function __invoke(CreateProjectRequest $request, CreateProjectAction $action): JsonResponse
    {
        $project = $action->run($request);

        return Response::create($project, ProjectTransformer::class)->created();
    }
}
