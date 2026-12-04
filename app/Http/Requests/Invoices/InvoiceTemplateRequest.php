<?php

declare(strict_types=1);

namespace App\Http\Requests\Invoices;

use App\Http\Requests\Base\BaseRequest;

class InvoiceTemplateRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'name' => [
                ...($this->isMethod('PATCH') ? ['sometimes'] : []),
                'required', 'string', 'max:150', 'not_regex:/\x00/',
            ],
            'language' => ['sometimes', 'required', 'string', 'in:ar,en'],
            'is_active' => ['sometimes', 'required', 'boolean'],
            'header_config' => ['bail', 'sometimes', 'array', 'max:50', new InvoiceJsonConfig],
            'footer_config' => ['bail', 'sometimes', 'array', 'max:50', new InvoiceJsonConfig],
            'sections_config' => ['bail', 'sometimes', 'array', 'list', 'max:50', new InvoiceJsonConfig],
        ];
    }
}
