<?php

declare(strict_types=1);

namespace App\Http\Requests\Archive;

use App\Helpers\ResponseHelper;
use App\Http\Requests\Base\BaseRequest;
use App\Models\Archive;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreArchiveRequest extends BaseRequest
{
    public function rules(): array
    {
        return array_fill_keys(Archive::ARCHIVE_ATTRIBUTES, ['bail', 'nullable', 'string', 'max:400', 'not_regex:/\\x00/']);
    }

    protected function failedValidation(Validator $validator): void
    {
        $details = [];

        foreach ($validator->failed() as $field => $rules) {
            $details[$field] = match (array_key_first($rules)) {
                'Max' => ['ar' => 'يجب ألا يتجاوز الحقل 400 حرف.', 'en' => 'The field must not exceed 400 characters.'],
                'NotRegex' => ['ar' => 'يحتوي الحقل على محرف غير مدعوم.', 'en' => 'The field contains an unsupported character.'],
                default => ['ar' => 'يجب أن تكون قيمة الحقل نصًا.', 'en' => 'The field must be a string.'],
            };
        }

        throw new HttpResponseException(ResponseHelper::error(
            ['ar' => 'يرجى مراجعة البيانات المدخلة.', 'en' => 'Please review the submitted data.'],
            (object) $details,
            422,
        ));
    }
}
