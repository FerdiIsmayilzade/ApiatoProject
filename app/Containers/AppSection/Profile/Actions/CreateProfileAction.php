<?php

namespace App\Containers\AppSection\Profile\Actions;

use App\Containers\AppSection\Profile\Models\Profile;
use App\Containers\AppSection\Profile\Tasks\CreateProfileTask;
use App\Containers\AppSection\Profile\UI\API\Requests\CreateProfileRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class CreateProfileAction extends ParentAction
{
    public function __construct(
        private readonly CreateProfileTask $createProfileTask,
    ) {
    }

    public function run(CreateProfileRequest $request): Profile
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->createProfileTask->run($data);
    }
}
