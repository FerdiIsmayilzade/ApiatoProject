<?php

namespace App\Containers\AppSection\Chat\UI\WEB\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;

final class SendMessageRequest extends ParentRequest
{
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:5000', 'not_regex:/^\s*$/u'],
        ];
    }
}
