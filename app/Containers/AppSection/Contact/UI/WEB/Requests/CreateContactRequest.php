<?php

namespace App\Containers\AppSection\Contact\UI\WEB\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class CreateContactRequest extends ParentRequest
{
    protected array $decode = [];

    public function rules(): array
    {
        return [];
    }
}
