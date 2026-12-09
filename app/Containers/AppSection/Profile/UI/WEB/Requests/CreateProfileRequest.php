<?php

namespace App\Containers\AppSection\Profile\UI\WEB\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class CreateProfileRequest extends ParentRequest
{
    protected array $decode = [];

    public function rules(): array
    {
        return [];
    }
}
