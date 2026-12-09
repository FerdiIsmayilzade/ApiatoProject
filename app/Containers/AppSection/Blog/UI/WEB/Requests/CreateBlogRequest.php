<?php

namespace App\Containers\AppSection\Blog\UI\WEB\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class CreateBlogRequest extends ParentRequest
{
    protected array $decode = [];

    public function rules(): array
    {
        return [];
    }
}
