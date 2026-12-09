<?php

namespace App\Containers\AppSection\Blog\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Blog\Actions\DeleteBlogAction;
use App\Containers\AppSection\Blog\UI\API\Requests\DeleteBlogRequest;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class DeleteBlogController extends ApiController
{
    public function __invoke(DeleteBlogRequest $request, DeleteBlogAction $action): JsonResponse
    {
        $action->run($request);

        return Response::noContent();
    }
}
