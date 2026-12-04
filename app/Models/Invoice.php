<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    public const DRAFT = 'DRAFT';

    public const ISSUED = 'ISSUED';

    protected $table = 'invoices_v1';

    protected $fillable = [
        'invoice_number', 'status', 'issue_date', 'due_date', 'issued_at',
        'bill_to_name', 'bill_to_address', 'issuer_snapshot', 'template_snapshot',
        'title', 'description', 'notes', 'currency_code', 'subtotal',
        'discount_total', 'tax_total', 'grand_total', 'created_by', 'updated_by',
    ];

    protected $attributes = [
        'status' => self::DRAFT,
        'subtotal' => '0.00',
        'discount_total' => '0.00',
        'tax_total' => '0.00',
        'grand_total' => '0.00',
    ];

    protected $casts = [
        'issue_date' => 'immutable_date',
        'due_date' => 'immutable_date',
        'issued_at' => 'immutable_datetime',
        'issuer_snapshot' => 'object',
        'template_snapshot' => 'object',
        'subtotal' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('line_number');
    }
}
