<?php

namespace App\Containers\AppSection\Resume\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class CreateResumeRequest extends ParentRequest
{
    protected array $decode = [];

    public function rules(): array
    {
        return [];
    }
}
