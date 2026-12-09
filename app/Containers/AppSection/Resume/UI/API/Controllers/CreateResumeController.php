<?php

namespace App\Containers\AppSection\Resume\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Resume\Actions\CreateResumeAction;
use App\Containers\AppSection\Resume\UI\API\Requests\CreateResumeRequest;
use App\Containers\AppSection\Resume\UI\API\Transformers\ResumeTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class CreateResumeController extends ApiController
{
    public function __invoke(CreateResumeRequest $request, CreateResumeAction $action): JsonResponse
    {
        $resume = $action->run($request);

        return Response::create($resume, ResumeTransformer::class)->created();
    }
}
