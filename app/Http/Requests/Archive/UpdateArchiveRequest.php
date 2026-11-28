<?php

declare(strict_types=1);

namespace App\Http\Requests\Archive;

class UpdateArchiveRequest extends StoreArchiveRequest
{
    public function rules(): array
    {
        return $this->attributeRules();
    }
}
