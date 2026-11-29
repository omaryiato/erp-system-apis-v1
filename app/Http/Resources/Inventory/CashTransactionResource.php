<?php

namespace App\Http\Resources\Inventory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CashTransactionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' =>
                $this->id,

            'transaction_number' =>
                $this->transaction_number,

            'transaction_type' =>
                $this->transaction_type,

            'amount' =>
                $this->amount,

            'transaction_date' =>
                $this->transaction_date,

            // 'project' => [
            //     'id' => $this->project?->id,
            //     'name' => $this->project?->project_name,
            // ],

            // 'supplier' => [
            //     'id' => $this->supplier?->id,
            //     'name' => $this->supplier?->name,
            // ],

            'reference_id' => $this->reference_id,
            'employee_payment_id' => $this->employee_payment_id,
            'party' => $this->whenLoaded('party', fn ($party) => [
                'id' => $party->id,
                'name' => $party->name,
                'is_active' => $party->is_active,
            ]),
            'revenue' => $this->whenLoaded('revenue', fn ($revenue) => [
                'id' => $revenue->id,
                'revenue_number' => $revenue->revenue_number,
                'project' => $revenue->relationLoaded('project') && $revenue->project ? [
                    'id' => $revenue->project->id,
                    'project_name' => $revenue->project->project_name,
                ] : null,
            ]),
            'purchase' => $this->whenLoaded('purchase', fn ($purchase) => [
                'id' => $purchase->id,
                'reference_number' => $purchase->reference_number,
                'supplier' => $purchase->relationLoaded('supplier') && $purchase->supplier ? [
                    'id' => $purchase->supplier->id,
                    'name' => $purchase->supplier->name,
                ] : null,
            ]),
            'expense' => $this->whenLoaded('expense', fn ($expense) => [
                'id' => $expense->id,
                'expense_number' => $expense->expense_number,
                'description' => $expense->description,
            ]),
            'employee_payment' => $this->whenLoaded('employeePayment', fn ($payment) => [
                'id' => $payment->id,
                'payment_type' => $payment->payment_type,
                'employee' => $payment->relationLoaded('employee') && $payment->employee ? [
                    'id' => $payment->employee->id,
                    'full_name' => $payment->employee->full_name,
                ] : null,
            ]),

            'description' =>
                $this->description,

            'notes' =>
                $this->notes,

            'created_at' =>
                $this->created_at?->format('Y-m-d H:i:s') ?? null,

            'updated_at' =>
                $this->updated_at?->format('Y-m-d H:i:s') ?? null,

            'payment_method' => $this->payment_method,
            'financial_account_id' => $this->financial_account_id ?? null,
            'financial_account_name' => $this->whenLoaded('financialAccount', fn () => $this->financialAccount?->name, null),

            'cheque_id' =>  $this->cheque_id ?? null,
            'cheque_number' =>  $this->whenLoaded('cheque', fn () => $this->cheque?->cheque_number, null),
        ];
    }
}
