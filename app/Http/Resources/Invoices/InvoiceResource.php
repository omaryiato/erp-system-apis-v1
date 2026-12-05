<?php

declare(strict_types=1);

namespace App\Http\Resources\Invoices;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'invoice_number' => $this->invoice_number,
            'status' => $this->status,
            'issue_date' => $this->issue_date?->format('Y-m-d H:i:s'),
            'due_date' => $this->due_date?->format('Y-m-d H:i:s'),
            'issued_at' => $this->issued_at?->format('Y-m-d H:i:s'),
            'bill_to_name' => $this->bill_to_name,
            'bill_to_address' => $this->whenHas('bill_to_address'),
            'issuer_snapshot' => $this->whenHas('issuer_snapshot'),
            'template_snapshot' => $this->whenHas('template_snapshot'),
            'title' => $this->title,
            'description' => $this->whenHas('description'),
            'notes' => $this->whenHas('notes'),
            'currency_code' => $this->currency_code,
            'subtotal' => $this->subtotal,
            'discount_total' => $this->discount_total,
            'tax_total' => $this->tax_total,
            'grand_total' => $this->grand_total,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            'items' => InvoiceItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
