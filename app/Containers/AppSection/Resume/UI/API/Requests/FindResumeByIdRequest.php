<?php

namespace App\Containers\AppSection\Resume\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class FindResumeByIdRequest extends ParentRequest
{
    protected array $decode = [
        'id',
    ];

    public function rules(): array
    {
        return [];
    }
}
