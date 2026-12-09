<?php

namespace App\Containers\AppSection\Resume\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Resume\Actions\ListResumesAction;
use App\Containers\AppSection\Resume\UI\API\Requests\ListResumesRequest;
use App\Containers\AppSection\Resume\UI\API\Transformers\ResumeTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class ListResumesController extends ApiController
{
    public function __invoke(ListResumesRequest $request, ListResumesAction $action): JsonResponse
    {
        $resumes = $action->run($request);

        return Response::create($resumes, ResumeTransformer::class)->ok();
    }
}
