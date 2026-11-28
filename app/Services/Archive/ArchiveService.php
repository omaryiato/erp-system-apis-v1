<?php

declare(strict_types=1);

namespace App\Services\Archive;

use App\Models\Archive;
use App\Repositories\Archive\ArchiveRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ArchiveService
{
    public function __construct(private readonly ArchiveRepository $repository) {}

    public function getAll(): LengthAwarePaginator
    {
        return $this->repository->getAll();
    }

    public function findById(string $id): Archive
    {
        return $this->repository->findById($id);
    }

    /** @return list<Archive> */
    public function createMany(array $records): array
    {
        // Nested validation can rebuild the list in a different key order.
        ksort($records);

        return DB::transaction(fn (): array => array_map(
            $this->repository->create(...),
            array_values($records),
        ));
    }

    public function update(string $id, array $attributes, bool $replace): Archive
    {
        if ($replace) {
            $attributes += array_fill_keys(Archive::ARCHIVE_ATTRIBUTES, null);
        }

        return $this->repository->update($this->repository->findById($id), $attributes);
    }

    public function delete(string $id): Archive
    {
        $archive = $this->repository->findById($id);
        $this->repository->delete($archive);

        return $archive;
    }
}
