<?php

namespace App\Containers\AppSection\Profile\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Profile\Actions\ListProfilesAction;
use App\Containers\AppSection\Profile\UI\API\Requests\ListProfilesRequest;
use App\Containers\AppSection\Profile\UI\API\Transformers\ProfileTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class ListProfilesController extends ApiController
{
    public function __invoke(ListProfilesRequest $request, ListProfilesAction $action): JsonResponse
    {
        $profiles = $action->run($request);

        return Response::create($profiles, ProfileTransformer::class)->ok();
    }
}
