<?php

namespace App\Containers\AppSection\Profile\Actions;

use App\Containers\AppSection\Profile\Models\Profile;
use App\Containers\AppSection\Profile\Tasks\UpdateProfileTask;
use App\Containers\AppSection\Profile\UI\API\Requests\UpdateProfileRequest;
use App\Ship\Parents\Actions\Action as ParentAction;

final class UpdateProfileAction extends ParentAction
{
    public function __construct(
        private readonly UpdateProfileTask $updateProfileTask,
    ) {
    }

    public function run(UpdateProfileRequest $request): Profile
    {
        $data = $request->sanitize([
            // add your request data here
        ]);

        return $this->updateProfileTask->run($data, $request->id);
    }
}
