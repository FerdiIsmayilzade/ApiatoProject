<?php

namespace App\Containers\AppSection\Contact\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class CreateContactRequest extends ParentRequest
{
    protected array $decode = [];

    public function rules(): array
    {
        return [];
    }
}
