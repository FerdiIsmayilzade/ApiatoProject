<?php

namespace App\Containers\AppSection\Resume\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Resume\Actions\DeleteResumeAction;
use App\Containers\AppSection\Resume\UI\API\Requests\DeleteResumeRequest;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class DeleteResumeController extends ApiController
{
    public function __invoke(DeleteResumeRequest $request, DeleteResumeAction $action): JsonResponse
    {
        $action->run($request);

        return Response::noContent();
    }
}
