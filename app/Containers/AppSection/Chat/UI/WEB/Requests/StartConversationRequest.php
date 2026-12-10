<?php

namespace App\Containers\AppSection\Chat\UI\WEB\Requests;

use App\Ship\Parents\Requests\Request as ParentRequest;
use Illuminate\Validation\Rule;

final class StartConversationRequest extends ParentRequest
{
    public function rules(): array
    {
        return [
            'recipient_id' => [
                'required',
                'integer',
                'exists:users,id',
                Rule::notIn([(int) auth('web')->id()]),
            ],
        ];
    }
}
