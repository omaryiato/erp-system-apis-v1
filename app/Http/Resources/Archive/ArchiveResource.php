<?php

declare(strict_types=1);

namespace App\Http\Resources\Archive;

use App\Models\Archive;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArchiveResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id]
            + $this->resource->only(Archive::ARCHIVE_ATTRIBUTES);
    }
}
