<?php

declare(strict_types=1);

namespace App\Repositories\Archive;

use App\Models\Archive;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ArchiveRepository
{
    public function getAll(): LengthAwarePaginator
    {
        return Archive::query()->orderByDesc('id')->paginate(25);
    }

    public function findById(string $id): Archive
    {
        // Reject out-of-range identifiers before PostgreSQL casts them to bigint.
        if (strlen($id) === 19 && strcmp($id, '9223372036854775807') > 0) {
            throw (new ModelNotFoundException)->setModel(Archive::class, [$id]);
        }

        return Archive::query()->findOrFail($id);
    }

    public function create(array $attributes): Archive
    {
        return Archive::query()->create($attributes);
    }

    public function update(Archive $archive, array $attributes): Archive
    {
        $archive->update($attributes);

        return $archive;
    }

    public function delete(Archive $archive): void
    {
        $archive->delete();
    }
}
