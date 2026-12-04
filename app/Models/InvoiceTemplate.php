<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceTemplate extends Model
{
    protected $table = 'invoice_templates_v1';

    protected $fillable = [
        'name', 'language', 'is_active', 'header_config', 'footer_config', 'sections_config',
    ];

    protected $attributes = [
        'language' => 'ar',
        'is_active' => true,
        'header_config' => '{}',
        'footer_config' => '{}',
        'sections_config' => '[]',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'header_config' => 'object',
        'footer_config' => 'object',
        'sections_config' => 'array',
    ];
}
