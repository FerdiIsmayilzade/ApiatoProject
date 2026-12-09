<?php

namespace App\Containers\AppSection\Blog\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Blog\Actions\ListBlogsAction;
use App\Containers\AppSection\Blog\UI\API\Requests\ListBlogsRequest;
use App\Containers\AppSection\Blog\UI\API\Transformers\BlogTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class ListBlogsController extends ApiController
{
    public function __invoke(ListBlogsRequest $request, ListBlogsAction $action): JsonResponse
    {
        $blogs = $action->run($request);

        return Response::create($blogs, BlogTransformer::class)->ok();
    }
}
