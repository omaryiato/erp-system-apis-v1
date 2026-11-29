<?php

namespace App\Models\Inventory;

use App\Models\Attendance\EmployeePayment;
use App\Models\Cheque;
use App\Models\FinancialAccount;
use App\Models\Party;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashTransaction extends Model
{
    public const PARTY_CREDIT = 'credit';

    public const PARTY_DEBIT = 'debit';

    public const PARTY_TYPES = [self::PARTY_CREDIT, self::PARTY_DEBIT];

    protected $table = 'cash_transactions_v1';

    protected $fillable = [
        'transaction_number',
        'transaction_type',
        // 'project_id',
        // 'supplier_id',
        'reference_id',
        'employee_payment_id',
        'amount',
        'transaction_date',
        'description',
        'notes',
        'created_by',
        'updated_by',
        'payment_method',
        'cheques_id',
        'financial_account_id',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function party(): BelongsTo
    {
        return $this->belongsTo(Party::class, 'reference_id');
    }

    public function revenue(): BelongsTo
    {
        return $this->belongsTo(Revenue::class, 'reference_id');
    }

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class, 'reference_id');
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class, 'reference_id');
    }

    public function employeePayment(): BelongsTo
    {
        return $this->belongsTo(EmployeePayment::class, 'employee_payment_id');
    }

    public function financialAccount(): BelongsTo
    {
        return $this->belongsTo(
            FinancialAccount::class,
            'financial_account_id',
            'id'
        );
    }

    public function cheque(): BelongsTo
    {
        return $this->belongsTo(
            Cheque::class,
            'cheque_id',
            'id'
        );
    }
}
