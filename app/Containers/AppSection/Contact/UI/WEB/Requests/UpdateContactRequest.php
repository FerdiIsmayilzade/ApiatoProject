<?php

namespace App\Containers\AppSection\Contact\UI\WEB\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class UpdateContactRequest extends ParentRequest
{
    protected array $decode = [
        'id',
    ];

    public function rules(): array
    {
        return [];
    }
}
