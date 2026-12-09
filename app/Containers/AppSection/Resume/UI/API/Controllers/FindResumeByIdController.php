<?php

namespace App\Containers\AppSection\Resume\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Resume\Actions\FindResumeByIdAction;
use App\Containers\AppSection\Resume\UI\API\Requests\FindResumeByIdRequest;
use App\Containers\AppSection\Resume\UI\API\Transformers\ResumeTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class FindResumeByIdController extends ApiController
{
    public function __invoke(FindResumeByIdRequest $request, FindResumeByIdAction $action): JsonResponse
    {
        $resume = $action->run($request);

        return Response::create($resume, ResumeTransformer::class)->ok();
    }
}
