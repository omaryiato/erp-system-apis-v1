<?php

declare(strict_types=1);

namespace App\Repositories\Invoices;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class InvoiceRepository
{
    /** @return Collection<int, Invoice> */
    public function getAll(): Collection
    {
        return Invoice::query()
            ->select([
                'id', 'invoice_number', 'status', 'title', 'bill_to_name', 'issue_date',
                'due_date', 'issued_at', 'currency_code', 'subtotal', 'discount_total',
                'tax_total', 'grand_total', 'created_at', 'updated_at',
            ])
            ->latest('id')
            ->get();
    }

    public function findById(int|string $id): Invoice
    {
        return $this->queryForId($id)->with('items')->firstOrFail();
    }

    public function findForUpdate(string $id): Invoice
    {
        return $this->queryForId($id)->lockForUpdate()->firstOrFail();
    }

    public function create(array $data): Invoice
    {
        return Invoice::query()->create($data);
    }

    public function update(Invoice $invoice, array $data): void
    {
        $invoice->update($data);
    }

    public function delete(Invoice $invoice): void
    {
        $invoice->delete();
    }

    /** @return Builder<Invoice> */
    private function queryForId(int|string $id): Builder
    {
        // Reject out-of-range route identifiers before PostgreSQL casts them to bigint.
        if (filter_var($id, FILTER_VALIDATE_INT) === false) {
            throw (new ModelNotFoundException)->setModel(Invoice::class, [$id]);
        }

        return Invoice::query()->whereKey($id);
    }
}
