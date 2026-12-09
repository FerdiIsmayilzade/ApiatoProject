<?php

namespace App\Containers\AppSection\Contact\Actions;

use App\Containers\AppSection\Contact\Models\Contact;
use App\Containers\AppSection\Contact\Tasks\UpdateContactTask;
use App\Containers\AppSection\Contact\UI\API\Requests\UpdateContactRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class UpdateContactAction extends ParentAction
{
    public function __construct(
        private readonly UpdateContactTask $updateContactTask,
    ) {
    }

    public function run(UpdateContactRequest $request): Contact
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->updateContactTask->run($data, $request->id);
    }
}
