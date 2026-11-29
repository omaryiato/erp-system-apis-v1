<?php

namespace App\Http\Requests\Inventory\Revenue;

use App\Http\Requests\Base\BaseRequest;

use Illuminate\Validation\Rule;


class UpdateRevenue extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'revenue_number' => [
                'bail',
                'required',
                'string',
                'max:50',
                Rule::unique(
                    'revenues_v1',
                    'revenue_number'
                )->ignore($this->route('revenue')),
            ],

            'project_id' => [
                'bail',
                'nullable',
                'integer',
                'exists:projects_v1,id',
            ],

            'revenue_date' => [
                'bail',
                'required',
                'date',
            ],

            'category' => [
                'bail',
                'required',
                'string',
                'max:100',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'amount' => [
                'bail',
                'required',
                'numeric',
                'gt:0',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ];
    }
}
