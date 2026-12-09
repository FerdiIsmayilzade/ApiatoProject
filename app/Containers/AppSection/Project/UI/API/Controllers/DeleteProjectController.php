<?php

namespace App\Containers\AppSection\Project\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Project\Actions\DeleteProjectAction;
use App\Containers\AppSection\Project\UI\API\Requests\DeleteProjectRequest;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class DeleteProjectController extends ApiController
{
    public function __invoke(DeleteProjectRequest $request, DeleteProjectAction $action): JsonResponse
    {
        $action->run($request);

        return Response::noContent();
    }
}
