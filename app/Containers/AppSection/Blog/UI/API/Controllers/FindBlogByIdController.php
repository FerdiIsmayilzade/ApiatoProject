<?php

namespace App\Containers\AppSection\Blog\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Blog\Actions\FindBlogByIdAction;
use App\Containers\AppSection\Blog\UI\API\Requests\FindBlogByIdRequest;
use App\Containers\AppSection\Blog\UI\API\Transformers\BlogTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class FindBlogByIdController extends ApiController
{
    public function __invoke(FindBlogByIdRequest $request, FindBlogByIdAction $action): JsonResponse
    {
        $blog = $action->run($request);

        return Response::create($blog, BlogTransformer::class)->ok();
    }
}
