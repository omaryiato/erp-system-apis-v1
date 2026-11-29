<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Http\Resources\Inventory\CashTransactionResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'is_active' => $this->is_active,
            'balance' => $this->balance,
            'cash_transactions' => CashTransactionResource::collection($this->whenLoaded('cashTransactions')),
        ];
    }
}
