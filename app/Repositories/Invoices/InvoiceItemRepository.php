<?php

declare(strict_types=1);

namespace App\Repositories\Invoices;

use App\Models\Invoice;

class InvoiceItemRepository
{
    public function deleteForInvoice(Invoice $invoice): void
    {
        $invoice->items()->delete();
    }

    public function insertForInvoice(Invoice $invoice, array $items): void
    {
        if ($items === []) {
            return;
        }

        $rows = array_map(
            static fn (array $item): array => ['invoice_id' => $invoice->getKey()] + $item,
            $items,
        );

        $invoice->items()->insert($rows);
    }

    public function existsForInvoice(Invoice $invoice): bool
    {
        return $invoice->items()->exists();
    }
}
