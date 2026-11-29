<?php

namespace App\Http\Requests\Inventory\CashTransaction;

use App\Http\Requests\Base\BaseRequest;
use App\Models\Inventory\CashTransaction;
use Illuminate\Validation\Rule;

class AddCashTransaction extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPartyMovement = in_array($this->input('transaction_type'), CashTransaction::PARTY_TYPES, true);
        $referenceTable = match ($this->input('transaction_type')) {
            'expense' => 'expenses_v1',
            'revenue' => 'revenues_v1',
            'purchase' => 'purchases_v1',
            default => null,
        };

        return [
            'transaction_type' => [
                'bail',
                'required',
                'string',
                Rule::in([
                    'revenue',
                    'expense',
                    // 'supplier',
                    // 'employee',
                    // 'other_income',
                    // 'other_expense',
                    'purchase',
                    ...CashTransaction::PARTY_TYPES,
                ]),
            ],

            'reference_id' => [
                'bail',
                'required',
                'integer',
                'min:1',
                ...($referenceTable === null ? [] : [Rule::exists($referenceTable, 'id')]),
            ],

            'payment_method' => [
                'bail',
                'required',
                'string',
                $isPartyMovement ? 'in:cash,bank_transfer' : 'in:cash,cheques,debts,bank_transfer',
            ],

            'financial_account_id' => [
                'bail',
                'required',
                'integer',
                $isPartyMovement
                    ? Rule::exists('financial_accounts_v1', 'id')->where('is_active', true)
                    : 'exists:financial_accounts_v1,id',
            ],

            'amount' => [
                'bail',
                'required',
                'numeric',
                'decimal:0,2',
                'gt:0',
                ...($isPartyMovement ? ['max:999999999999.99'] : []),
            ],

            'transaction_date' => [
                'bail',
                'required',
                'date',
            ],

            'description' => [
                'bail',
                'nullable',
                'string',
            ],

            'notes' => [
                'bail',
                'nullable',
                'string',
            ],
            'transaction_number' => [
                'bail',
                'required',
                'string',
                ...($isPartyMovement ? ['max:50'] : []),
            ],
        ];
    }
}
