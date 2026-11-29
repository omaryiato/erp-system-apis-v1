<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    protected $table = 'parties_v1';

    protected $fillable = ['name', 'is_active', 'created_by', 'updated_by'];

    protected $attributes = ['is_active' => true];

    protected $casts = ['is_active' => 'boolean', 'balance' => 'decimal:2'];
}
