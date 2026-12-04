<?php

declare(strict_types=1);

namespace App\Services\Invoices;

use App\Exceptions\BusinessValidationException;
use App\Models\InvoiceTemplate;
use App\Repositories\Invoices\InvoiceTemplateRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class InvoiceTemplateService
{
    public function __construct(private InvoiceTemplateRepository $repository) {}

    public function getAll(): Collection
    {
        return $this->repository->getAll();
    }

    public function findById(string $id): InvoiceTemplate
    {
        return $this->repository->findById($id)
            ?? throw (new ModelNotFoundException)->setModel(InvoiceTemplate::class, [$id]);
    }

    public function create(array $data): InvoiceTemplate
    {
        return $this->repository->create($this->normalizeConfig($data));
    }

    public function update(string $id, array $data): InvoiceTemplate
    {
        return $this->repository->update($this->findById($id), $this->normalizeConfig($data));
    }

    public function delete(string $id): void
    {
        $this->repository->delete($this->findById($id));
    }

    public function snapshotForIssue(int $id): object
    {
        $template = $this->repository->findById($id);

        if ($template === null || ! $template->is_active) {
            throw BusinessValidationException::forField('invoice_template_id', 'business.invoice_template_inactive');
        }

        return (object) [
            'id' => $template->id,
            'name' => $template->name,
            'language' => $template->language,
            'header_config' => $template->header_config,
            'footer_config' => $template->footer_config,
            'sections_config' => $template->sections_config,
        ];
    }

    private function normalizeConfig(array $data): array
    {
        foreach (['header_config', 'footer_config'] as $field) {
            if (! array_key_exists($field, $data)) {
                continue;
            }

            if ($data[$field] !== [] && array_is_list($data[$field])) {
                throw BusinessValidationException::forField($field, 'business.invoice_config_object');
            }

            $data[$field] = (object) $data[$field];
        }

        return $data;
    }
}
