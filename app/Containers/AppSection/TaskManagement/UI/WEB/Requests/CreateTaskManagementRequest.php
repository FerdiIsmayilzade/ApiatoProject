<?php

namespace App\Containers\AppSection\TaskManagement\UI\WEB\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class CreateTaskManagementRequest extends ParentRequest
{
    protected array $decode = [];

    public function rules(): array
    {
        return [];
    }
}
