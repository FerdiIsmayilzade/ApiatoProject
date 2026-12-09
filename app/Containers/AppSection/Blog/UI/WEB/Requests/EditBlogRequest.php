<?php

namespace App\Containers\AppSection\Blog\UI\WEB\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class EditBlogRequest extends ParentRequest
{
    protected array $decode = [
        'id',
    ];

    public function rules(): array
    {
        return [];
    }
}
