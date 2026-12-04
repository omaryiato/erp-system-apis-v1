<?php

declare(strict_types=1);

namespace App\Http\Requests\Invoices;

use App\Http\Requests\Base\BaseRequest;

class InvoiceRequest extends BaseRequest
{
    protected function prepareForValidation(): void
    {
        $items = $this->input('items');

        if (! is_array($items)) {
            return;
        }

        foreach ($items as &$item) {
            if (! is_array($item)) {
                continue;
            }

            foreach (['quantity', 'unit_price', 'discount_amount', 'tax_rate'] as $field) {
                $value = $item[$field] ?? null;

                // Preserve the decimal digits that PHP's default float-to-string conversion can drop.
                if (is_float($value) && is_finite($value)) {
                    $item[$field] = json_encode($value, JSON_THROW_ON_ERROR);
                }
            }
        }

        $this->merge(['items' => $items]);
    }

    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255', 'not_regex:/\x00/'],
            'description' => ['nullable', 'string', 'max:10000', 'not_regex:/\x00/'],
            'notes' => ['nullable', 'string', 'max:10000', 'not_regex:/\x00/'],
            'bill_to_name' => ['nullable', 'string', 'max:255', 'not_regex:/\x00/'],
            'bill_to_address' => ['nullable', 'string', 'max:2000', 'not_regex:/\x00/'],
            'issue_date' => ['nullable', 'date_format:Y-m-d'],
            'due_date' => ['nullable', 'date_format:Y-m-d'],
            'currency_code' => [
                ...($this->isMethod('PATCH') ? ['sometimes'] : []),
                'required', 'string', 'regex:/\A[A-Z]{3}\z/',
            ],
            'items' => ['sometimes', 'array', 'list', 'max:500'],
            'items.*' => ['required', 'array:description,quantity,unit_price,discount_amount,tax_rate'],
            'items.*.description' => ['required', 'string', 'max:4000', 'not_regex:/\x00/'],
            'items.*.quantity' => ['required', 'numeric', 'decimal:0,3', 'min:0.001', 'max:999999999999.999'],
            'items.*.unit_price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999999.99'],
            'items.*.discount_amount' => ['sometimes', 'required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999999.99'],
            'items.*.tax_rate' => ['sometimes', 'required', 'numeric', 'decimal:0,2', 'min:0', 'max:100'],
        ];
    }
}
