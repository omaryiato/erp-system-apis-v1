<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\BusinessValidationException;
use App\Models\Party;
use App\Repositories\PartyRepository;
use Illuminate\Database\Eloquent\Collection;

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
}
