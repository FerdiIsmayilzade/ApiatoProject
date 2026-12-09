<?php

namespace App\Containers\AppSection\Contact\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Contact\Actions\DeleteContactAction;
use App\Containers\AppSection\Contact\UI\API\Requests\DeleteContactRequest;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class DeleteContactController extends ApiController
{
    public function __invoke(DeleteContactRequest $request, DeleteContactAction $action): JsonResponse
    {
        $action->run($request);

        return Response::noContent();
    }
}
