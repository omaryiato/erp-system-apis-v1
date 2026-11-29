<?php

namespace App\Repositories\Inventory;

use App\Models\Inventory\CashTransaction;
use App\Models\Inventory\Expense;
use App\Models\Inventory\Purchase;
use App\Models\Inventory\Revenue;
use Illuminate\Database\Eloquent\Collection;

class CashTransactionRepository
{
    public function create(array $data): CashTransaction
    {
        return $this->loadDetails(CashTransaction::create($data));
    }

    public function findById(int $id): CashTransaction
    {
        return $this->loadDetails(CashTransaction::query()->findOrFail($id));
    }

    public function lockById(int $id): CashTransaction
    {
        return CashTransaction::query()->lockForUpdate()->findOrFail($id);
    }

    public function update(CashTransaction $transaction, array $data): CashTransaction
    {
        $transaction->update($data);

        return $this->loadDetails($transaction);
    }

    public function lockReferenceAmount(string $type, int $referenceId): string
    {
        $query = match ($type) {
            'expense' => Expense::query(),
            'revenue' => Revenue::query(),
            'purchase' => Purchase::query(),
        };

        return (string) $query->lockForUpdate()->findOrFail($referenceId)->amount;
    }

    public function sumForReference(string $type, int $referenceId, ?int $exceptId = null): string
    {
        return (string) CashTransaction::query()
            ->where('transaction_type', $type)
            ->where('reference_id', $referenceId)
            ->when($exceptId !== null, fn ($query) => $query->whereKeyNot($exceptId))
            ->sum('amount');
    }

    public function getAll(): Collection
    {
        $transactions = CashTransaction::query()
            ->with([
                'financialAccount',
                'cheque',
            ])
            ->latest('transaction_date')
            ->latest('id')
            ->get();

        self::loadReferences($transactions);

        return $transactions;
    }

    public static function loadReferences(Collection $transactions): void
    {
        // Reference IDs can overlap across tables, so load each relation only for its transaction type.
        $transactions->whereIn('transaction_type', CashTransaction::PARTY_TYPES)->load('party');
        $transactions->where('transaction_type', 'revenue')->load('revenue.project');
        $transactions->where('transaction_type', 'purchase')->load('purchase.supplier');
        $transactions->where('transaction_type', 'expense')->load('expense');
        $transactions->whereNotNull('employee_payment_id')->load('employeePayment.employee');
    }

    private function loadDetails(CashTransaction $transaction): CashTransaction
    {
        $transaction->load(['financialAccount', 'cheque']);
        self::loadReferences(new Collection([$transaction]));

        return $transaction;
    }
}
