<?php

declare(strict_types=1);

namespace App\Http\Requests\Invoices;

use App\Http\Requests\Base\BaseRequest;

class IssueInvoiceRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'invoice_template_id' => ['required', 'integer', 'min:1'],
            'issuer_snapshot' => ['bail', 'required', 'array', 'max:50', new InvoiceJsonConfig],
        ];
    }
}
