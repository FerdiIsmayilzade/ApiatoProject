<?php

namespace App\Containers\AppSection\Blog\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Blog\Actions\CreateBlogAction;
use App\Containers\AppSection\Blog\UI\API\Requests\CreateBlogRequest;
use App\Containers\AppSection\Blog\UI\API\Transformers\BlogTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class CreateBlogController extends ApiController
{
    public function __invoke(CreateBlogRequest $request, CreateBlogAction $action): JsonResponse
    {
        $blog = $action->run($request);

        return Response::create($blog, BlogTransformer::class)->created();
    }
}
