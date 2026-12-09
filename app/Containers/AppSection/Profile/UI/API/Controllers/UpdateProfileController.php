<?php

namespace App\Containers\AppSection\Profile\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Profile\Actions\UpdateProfileAction;
use App\Containers\AppSection\Profile\UI\API\Requests\UpdateProfileRequest;
use App\Containers\AppSection\Profile\UI\API\Transformers\ProfileTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class UpdateProfileController extends ApiController
{
    public function __invoke(UpdateProfileRequest $request, UpdateProfileAction $action): JsonResponse
    {
        $profile = $action->run($request);

        return Response::create($profile, ProfileTransformer::class)->ok();
    }
}
