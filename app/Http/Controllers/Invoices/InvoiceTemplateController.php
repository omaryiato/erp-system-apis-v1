<?php

declare(strict_types=1);

namespace App\Http\Controllers\Invoices;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\InvoiceTemplateRequest;
use App\Http\Resources\Invoices\InvoiceTemplateResource;
use App\Services\Invoices\InvoiceTemplateService;
use Illuminate\Http\JsonResponse;

class InvoiceTemplateController extends Controller
{
    public function __construct(private InvoiceTemplateService $service) {}

    public function index(): JsonResponse
    {
        return ResponseHelper::success(InvoiceTemplateResource::collection($this->service->getAll()));
    }

    public function show(string $invoiceTemplate): JsonResponse
    {
        return ResponseHelper::success(new InvoiceTemplateResource($this->service->findById($invoiceTemplate)));
    }

    public function store(InvoiceTemplateRequest $request): JsonResponse
    {
        $template = $this->service->create($request->validated());

        return ResponseHelper::success(new InvoiceTemplateResource($template), code: 201);
    }

    public function update(InvoiceTemplateRequest $request, string $invoiceTemplate): JsonResponse
    {
        $template = $this->service->update($invoiceTemplate, $request->validated());

        return ResponseHelper::success(new InvoiceTemplateResource($template));
    }

    public function destroy(string $invoiceTemplate): JsonResponse
    {
        $this->service->delete($invoiceTemplate);

        return ResponseHelper::success();
    }
}
