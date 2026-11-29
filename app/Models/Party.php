<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Inventory\CashTransaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Party extends Model
{
    protected $table = 'parties_v1';

    protected $fillable = ['name', 'is_active', 'created_by', 'updated_by'];

    protected $attributes = ['is_active' => true];

    protected $casts = ['is_active' => 'boolean', 'balance' => 'decimal:2'];

    public function cashTransactions(): HasMany
    {
        return $this->hasMany(CashTransaction::class, 'reference_id')
            ->whereIn('cash_transactions_v1.transaction_type', CashTransaction::PARTY_TYPES)
            ->chaperone('party');
    }
}
