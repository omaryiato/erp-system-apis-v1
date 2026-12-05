<?php

declare(strict_types=1);

namespace App\Services\Invoices;

use App\Exceptions\BusinessValidationException;
use App\Models\Invoice;
use App\Repositories\Invoices\InvoiceRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class InvoiceService
{
    public function __construct(
        private InvoiceRepository $repository,
        private InvoiceItemService $items,
        private InvoiceTemplateService $templates,
    ) {}

    /** @return Collection<int, Invoice> */
    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    public function findById(string $id): Invoice
    {
        return $this->repository->findById($id);
    }

    public function create(array $data, int $actorId): Invoice
    {
        $this->validateDates($data['issue_date'] ?? null, $data['due_date'] ?? null);
        $calculation = $this->items->calculate(Arr::pull($data, 'items', []));
        $attributes = $data + $calculation['totals'] + ['created_by' => $actorId];

        if ($calculation['items'] === []) {
            $invoice = $this->repository->create($attributes);

            return $this->repository->findById($invoice->id);
        }

        return DB::transaction(function () use ($attributes, $calculation): Invoice {
            $invoice = $this->repository->create($attributes);
            $this->items->insertForInvoice($invoice, $calculation['items']);

            return $this->repository->findById($invoice->id);
        });
    }

    public function update(string $id, array $data, int $actorId): Invoice
    {
        $replaceItems = array_key_exists('items', $data);
        $calculation = $replaceItems ? $this->items->calculate(Arr::pull($data, 'items')) : null;

        return DB::transaction(function () use ($id, $data, $actorId, $calculation): Invoice {
            $invoice = $this->findDraftForUpdate($id);
            $this->validateDates(
                array_key_exists('issue_date', $data) ? $data['issue_date'] : $invoice->issue_date?->toDateString(),
                array_key_exists('due_date', $data) ? $data['due_date'] : $invoice->due_date?->toDateString(),
            );

            if ($calculation !== null) {
                $this->items->deleteForInvoice($invoice);
                $this->items->insertForInvoice($invoice, $calculation['items']);
                $data += $calculation['totals'];
            }

            $this->repository->update($invoice, $data + ['updated_by' => $actorId]);

            return $this->repository->findById($id);
        });
    }

    public function issue(string $id, int $templateId, array $issuer, int $actorId): Invoice
    {
        if (array_is_list($issuer)) {
            throw BusinessValidationException::forField('issuer_snapshot', 'business.invoice_config_object');
        }

        return DB::transaction(function () use ($id, $templateId, $issuer, $actorId): Invoice {
            $invoice = $this->findDraftForUpdate($id);

            if (trim((string) $invoice->bill_to_name) === '') {
                throw BusinessValidationException::forField('bill_to_name', 'business.invoice_bill_to_required');
            }

            if (! $this->items->existsForInvoice($invoice)) {
                throw BusinessValidationException::forField('items', 'business.invoice_items_required');
            }

            $issuedAt = now();
            $issueDate = $invoice->issue_date?->toDateString() ?? $issuedAt->toDateString();
            $this->validateDates($issueDate, $invoice->due_date?->toDateString());

            $this->repository->update($invoice, [
                'status' => Invoice::ISSUED,
                'invoice_number' => 'INV-'.$invoice->id,
                'issue_date' => $issueDate,
                'issued_at' => $issuedAt,
                'issuer_snapshot' => (object) $issuer,
                'template_snapshot' => $this->templates->snapshotForIssue($templateId),
                'updated_by' => $actorId,
            ]);

            return $this->repository->findById($id);
        });
    }

    public function delete(string $id): void
    {
        DB::transaction(function () use ($id): void {
            $invoice = $this->findDraftForUpdate($id);
            $this->items->deleteForInvoice($invoice);
            $this->repository->delete($invoice);
        });
    }

    private function findDraftForUpdate(string $id): Invoice
    {
        $invoice = $this->repository->findForUpdate($id);

        if ($invoice->status !== Invoice::DRAFT) {
            throw new ConflictHttpException;
        }

        return $invoice;
    }

    private function validateDates(?string $issueDate, ?string $dueDate): void
    {
        if ($issueDate !== null && $dueDate !== null && $dueDate < $issueDate) {
            throw BusinessValidationException::forField('due_date', 'business.invoice_due_before_issue');
        }
    }
}
