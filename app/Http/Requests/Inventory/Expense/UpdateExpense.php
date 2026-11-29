<?php

namespace App\Http\Requests\Inventory\Expense;

use App\Http\Requests\Base\BaseRequest;


use Illuminate\Validation\Rule;

class UpdateExpense extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'expense_number' => [
                'bail',
                'required',
                'string',
                'max:50',
                Rule::unique(
                    'expenses_v1',
                    'expense_number'
                )->ignore($this->route('expense')),
            ],

            'expense_date' => [
                'bail',
                'required',
                'date',
            ],

            'category_id' => [
                'bail',
                'required',
                'integer',
                'exists:expenses_categories_v1,id',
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
