<?php

declare(strict_types=1);

namespace App\Repositories\Invoices;

use App\Models\InvoiceTemplate;
use Illuminate\Database\Eloquent\Collection;

class InvoiceTemplateRepository
{
    public function getAll(): Collection
    {
        return InvoiceTemplate::query()->orderBy('name')->orderBy('id')->get();
    }

    public function findById(int|string $id): ?InvoiceTemplate
    {
        if (filter_var($id, FILTER_VALIDATE_INT) === false) {
            return null;
        }

        return InvoiceTemplate::query()->find($id);
    }

    public function create(array $data): InvoiceTemplate
    {
        return InvoiceTemplate::query()->create($data);
    }

    public function update(InvoiceTemplate $template, array $data): InvoiceTemplate
    {
        $template->update($data);

        return $template;
    }

    public function delete(InvoiceTemplate $template): void
    {
        $template->delete();
    }
}
