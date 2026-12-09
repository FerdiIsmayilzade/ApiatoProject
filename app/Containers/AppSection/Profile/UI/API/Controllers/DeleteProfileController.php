<?php

namespace App\Containers\AppSection\Profile\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Profile\Actions\DeleteProfileAction;
use App\Containers\AppSection\Profile\UI\API\Requests\DeleteProfileRequest;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class DeleteProfileController extends ApiController
{
    public function __invoke(DeleteProfileRequest $request, DeleteProfileAction $action): JsonResponse
    {
        $action->run($request);

        return Response::noContent();
    }
}
