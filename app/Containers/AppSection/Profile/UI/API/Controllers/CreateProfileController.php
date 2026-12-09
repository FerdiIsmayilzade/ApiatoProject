<?php

namespace App\Containers\AppSection\Profile\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Profile\Actions\CreateProfileAction;
use App\Containers\AppSection\Profile\UI\API\Requests\CreateProfileRequest;
use App\Containers\AppSection\Profile\UI\API\Transformers\ProfileTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class CreateProfileController extends ApiController
{
    public function __invoke(CreateProfileRequest $request, CreateProfileAction $action): JsonResponse
    {
        $profile = $action->run($request);

        return Response::create($profile, ProfileTransformer::class)->created();
    }
}
