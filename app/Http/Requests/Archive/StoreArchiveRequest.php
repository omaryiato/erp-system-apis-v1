<?php

declare(strict_types=1);

namespace App\Http\Requests\Archive;

use App\Http\Requests\Base\BaseRequest;
use App\Models\Archive;

class StoreArchiveRequest extends BaseRequest
{
    public function rules(): array
    {
        return array_fill_keys(Archive::ARCHIVE_ATTRIBUTES, ['bail', 'nullable', 'string', 'max:400', 'not_regex:/\x00/']);
    }
}
