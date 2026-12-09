<?php

namespace App\Containers\AppSection\Resume\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Resume\Actions\UpdateResumeAction;
use App\Containers\AppSection\Resume\UI\API\Requests\UpdateResumeRequest;
use App\Containers\AppSection\Resume\UI\API\Transformers\ResumeTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class UpdateResumeController extends ApiController
{
    public function __invoke(UpdateResumeRequest $request, UpdateResumeAction $action): JsonResponse
    {
        $resume = $action->run($request);

        return Response::create($resume, ResumeTransformer::class)->ok();
    }
}
