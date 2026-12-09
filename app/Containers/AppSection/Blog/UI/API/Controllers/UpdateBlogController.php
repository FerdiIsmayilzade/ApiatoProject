<?php

namespace App\Containers\AppSection\Blog\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Blog\Actions\UpdateBlogAction;
use App\Containers\AppSection\Blog\UI\API\Requests\UpdateBlogRequest;
use App\Containers\AppSection\Blog\UI\API\Transformers\BlogTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class UpdateBlogController extends ApiController
{
    public function __invoke(UpdateBlogRequest $request, UpdateBlogAction $action): JsonResponse
    {
        $blog = $action->run($request);

        return Response::create($blog, BlogTransformer::class)->ok();
    }
}
