<?php

namespace App\Containers\AppSection\Contact\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Contact\Actions\CreateContactAction;
use App\Containers\AppSection\Contact\UI\API\Requests\CreateContactRequest;
use App\Containers\AppSection\Contact\UI\API\Transformers\ContactTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class CreateContactController extends ApiController
{
    public function __invoke(CreateContactRequest $request, CreateContactAction $action): JsonResponse
    {
        $contact = $action->run($request);

        return Response::create($contact, ContactTransformer::class)->created();
    }
}
