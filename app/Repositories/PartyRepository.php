<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Inventory\CashTransaction;
use App\Models\Party;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class PartyRepository
{
    public function getAll(): Collection
    {
        return $this->withBalance()->orderBy('name')->orderBy('id')->get();
    }

    public function findById(int $id): Party
    {
        return $this->withBalance()->findOrFail($id);
    }

    public function create(array $data): Party
    {
        $party = Party::create($data);
        $party->balance = '0.00';
        $party->setRelation('cashTransactions', new Collection);

        return $party;
    }

    public function update(Party $party, array $data): Party
    {
        $party->update($data);

        return $this->findById($party->id);
    }

    public function lockById(int $id): ?Party
    {
        return Party::query()->lockForUpdate()->find($id);
    }

    public function hasCashTransactions(Party $party): bool
    {
        return $party->cashTransactions()->exists();
    }

    public function delete(Party $party): void
    {
        $party->delete();
    }

    private function withBalance(): Builder
    {
        return Party::query()->with([
            'cashTransactions' => fn ($query) => $query
                ->with(['financialAccount', 'cheque'])
                ->latest('transaction_date')
                ->latest('id'),
        ])->addSelect([
            'balance' => CashTransaction::query()
                ->selectRaw('COALESCE(SUM(CASE WHEN transaction_type = ? THEN amount ELSE -amount END), 0)', [CashTransaction::PARTY_CREDIT])
                ->whereColumn('reference_id', 'parties_v1.id')
                ->whereIn('transaction_type', CashTransaction::PARTY_TYPES),
        ]);
    }
}
