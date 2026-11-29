<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\BusinessValidationException;
use App\Exceptions\PartyHasCashTransactionsException;
use App\Models\Party;
use App\Repositories\PartyRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class PartyService
{
    public function __construct(private PartyRepository $repository) {}

    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    public function findById(int $id): Party
    {
        return $this->repository->findById($id);
    }

    public function create(array $data, int $actorId): Party
    {
        return $this->repository->create(['created_by' => $actorId] + $data);
    }

    public function update(Party $party, array $data, int $actorId): Party
    {
        return $this->repository->update($party, ['updated_by' => $actorId] + $data);
    }

    public function ensureActiveForTransaction(int $id): void
    {
        if (! $this->repository->lockById($id)?->is_active) {
            throw BusinessValidationException::forField('reference_id', 'business.party_must_be_active');
        }
    }

    public function delete(int $id): void
    {
        DB::transaction(function () use ($id): void {
            // Cash transaction creation takes the same lock before inserting a party movement.
            $party = $this->repository->lockById($id)
                ?? throw (new ModelNotFoundException)->setModel(Party::class, [$id]);

            if ($this->repository->hasCashTransactions($party)) {
                throw new PartyHasCashTransactionsException;
            }

            $this->repository->delete($party);
        });
    }
}
