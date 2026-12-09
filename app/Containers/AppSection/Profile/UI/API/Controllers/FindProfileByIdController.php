<?php

namespace App\Containers\AppSection\Profile\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Profile\Actions\FindProfileByIdAction;
use App\Containers\AppSection\Profile\UI\API\Requests\FindProfileByIdRequest;
use App\Containers\AppSection\Profile\UI\API\Transformers\ProfileTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class FindProfileByIdController extends ApiController
{
    public function __invoke(FindProfileByIdRequest $request, FindProfileByIdAction $action): JsonResponse
    {
        $profile = $action->run($request);

        return Response::create($profile, ProfileTransformer::class)->ok();
    }
}
