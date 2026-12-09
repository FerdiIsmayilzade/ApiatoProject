<?php

namespace App\Containers\AppSection\Profile\UI\WEB\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class FindProfileByIdRequest extends ParentRequest
{
    protected array $decode = [
        'id',
    ];

    public function rules(): array
    {
        return [];
    }
}
