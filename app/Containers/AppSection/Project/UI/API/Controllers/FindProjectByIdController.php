<?php

namespace App\Containers\AppSection\Project\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Project\Actions\FindProjectByIdAction;
use App\Containers\AppSection\Project\UI\API\Requests\FindProjectByIdRequest;
use App\Containers\AppSection\Project\UI\API\Transformers\ProjectTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class FindProjectByIdController extends ApiController
{
    public function __invoke(FindProjectByIdRequest $request, FindProjectByIdAction $action): JsonResponse
    {
        $project = $action->run($request);

        return Response::create($project, ProjectTransformer::class)->ok();
    }
}
