<?php

namespace App\Containers\AppSection\Resume\UI\WEB\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class ListResumesRequest extends ParentRequest
{
    protected array $decode = [];

    public function rules(): array
    {
        return [];
    }
}
