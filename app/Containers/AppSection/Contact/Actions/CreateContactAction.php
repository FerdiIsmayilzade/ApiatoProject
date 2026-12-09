<?php

namespace App\Containers\AppSection\Contact\Actions;

use App\Containers\AppSection\Contact\Models\Contact;
use App\Containers\AppSection\Contact\Tasks\CreateContactTask;
use App\Containers\AppSection\Contact\UI\API\Requests\CreateContactRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class CreateContactAction extends ParentAction
{
    public function __construct(
        private readonly CreateContactTask $createContactTask,
    ) {
    }

    public function run(CreateContactRequest $request): Contact
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->createContactTask->run($data);
    }
}
