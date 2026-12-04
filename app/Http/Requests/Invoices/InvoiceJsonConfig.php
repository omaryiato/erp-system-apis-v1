<?php

declare(strict_types=1);

namespace App\Http\Requests\Invoices;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class InvoiceJsonConfig implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $encoded = json_encode($value, depth: 64);

        // PostgreSQL JSONB rejects U+0000, even inside nested values and keys.
        if ($encoded === false || str_contains(str_replace('\\\\', '', $encoded), '\u0000')) {
            $fail('validation.invoice_json_config')->translate();
        }
    }
}
