<?php

namespace App\Containers\AppSection\Contact\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class DeleteContactRequest extends ParentRequest
{
    protected array $decode = [
        'id',
    ];

    public function rules(): array
    {
        return [];
    }
}
