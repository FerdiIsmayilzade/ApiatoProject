<?php

namespace App\Containers\AppSection\Contact\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Contact\Actions\FindContactByIdAction;
use App\Containers\AppSection\Contact\UI\API\Requests\FindContactByIdRequest;
use App\Containers\AppSection\Contact\UI\API\Transformers\ContactTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class FindContactByIdController extends ApiController
{
    public function __invoke(FindContactByIdRequest $request, FindContactByIdAction $action): JsonResponse
    {
        $contact = $action->run($request);

        return Response::create($contact, ContactTransformer::class)->ok();
    }
}
