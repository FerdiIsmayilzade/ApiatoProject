<?php

namespace App\Containers\AppSection\Project\UI\API\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class FindProjectByIdRequest extends ParentRequest
{
    protected array $decode = [
        'id',
    ];

    public function rules(): array
    {
        return [];
    }
}
