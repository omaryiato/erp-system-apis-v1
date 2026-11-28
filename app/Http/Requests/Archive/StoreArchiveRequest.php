<?php

declare(strict_types=1);

namespace App\Http\Requests\Archive;

use App\Http\Requests\Base\BaseRequest;
use App\Models\Archive;

class StoreArchiveRequest extends BaseRequest
{
    public function rules(): array
    {
        $rules = [
            'archives' => ['bail', 'required', 'array', 'list', 'max:100'],
            'archives.*' => ['bail', 'array:'.implode(',', Archive::ARCHIVE_ATTRIBUTES)],
        ];

        foreach ($this->attributeRules() as $attribute => $attributeRules) {
            $rules['archives.*.'.$attribute] = $attributeRules;
        }

        return $rules;
    }

    protected function attributeRules(): array
    {
        return array_fill_keys(Archive::ARCHIVE_ATTRIBUTES, ['bail', 'nullable', 'string', 'max:400', 'not_regex:/\x00/']);
    }
}
