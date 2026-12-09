<?php

namespace App\Containers\AppSection\Contact\UI\API\Controllers;

use Apiato\Support\Facades\Response;
use App\Containers\AppSection\Contact\Actions\UpdateContactAction;
use App\Containers\AppSection\Contact\UI\API\Requests\UpdateContactRequest;
use App\Containers\AppSection\Contact\UI\API\Transformers\ContactTransformer;
use App\Ship\Parents\Controllers\ApiController;
use Illuminate\Http\JsonResponse;

final class UpdateContactController extends ApiController
{
    public function __invoke(UpdateContactRequest $request, UpdateContactAction $action): JsonResponse
    {
        $contact = $action->run($request);

        return Response::create($contact, ContactTransformer::class)->ok();
    }
}
