<?php

declare(strict_types=1);

namespace App\Http\Requests\Invoices;

use App\Http\Requests\Base\BaseRequest;

class ListInvoicesRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'required', 'integer', 'min:1', 'max:2147483647'],
            'per_page' => ['sometimes', 'required', 'integer', 'min:1', 'max:100'],
        ];
    }
}
