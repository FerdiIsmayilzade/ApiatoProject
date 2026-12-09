<?php

namespace App\Containers\AppSection\Contact\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Contact\Actions\ListContactsAction;
use App\Containers\AppSection\Contact\UI\API\Requests\ListContactsRequest;
use App\Containers\AppSection\Contact\UI\API\Transformers\ContactTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class ListContactsController extends ApiController
{
    public function __invoke(ListContactsRequest $request, ListContactsAction $action): JsonResponse
    {
        $contacts = $action->run($request);

        return Response::create($contacts, ContactTransformer::class)->ok();
    }
}
