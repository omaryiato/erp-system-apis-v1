<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Base\BaseRequest;

class PartyRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                ...($this->isMethod('PATCH') ? ['sometimes'] : []),
                'required',
                'string',
                'max:150',
            ],
            'is_active' => ['sometimes', 'required', 'boolean'],
        ];
    }
}
