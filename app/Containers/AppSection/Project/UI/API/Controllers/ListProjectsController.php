<?php

namespace App\Containers\AppSection\Project\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Project\Actions\ListProjectsAction;
use App\Containers\AppSection\Project\UI\API\Requests\ListProjectsRequest;
use App\Containers\AppSection\Project\UI\API\Transformers\ProjectTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class ListProjectsController extends ApiController
{
    public function __invoke(ListProjectsRequest $request, ListProjectsAction $action): JsonResponse
    {
        $projects = $action->run($request);

        return Response::create($projects, ProjectTransformer::class)->ok();
    }
}
