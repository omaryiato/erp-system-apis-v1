<?php

declare(strict_types=1);

namespace App\Http\Controllers\Invoices;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Invoices\InvoiceRequest;
use App\Http\Requests\Invoices\IssueInvoiceRequest;
use App\Http\Requests\Invoices\ListInvoicesRequest;
use App\Http\Resources\Invoices\InvoiceResource;
use App\Services\Invoices\InvoiceService;
use Illuminate\Http\JsonResponse;

class InvoiceController extends Controller
{
    public function __construct(private InvoiceService $service) {}

    public function index(ListInvoicesRequest $request): JsonResponse
    {
        $invoices = $this->service->getAll((int) $request->validated('per_page', 25));

        return ResponseHelper::success([
            'items' => InvoiceResource::collection($invoices->getCollection()),
            'pagination' => [
                'current_page' => $invoices->currentPage(),
                'last_page' => $invoices->lastPage(),
                'per_page' => $invoices->perPage(),
                'total' => $invoices->total(),
            ],
        ]);
    }

    public function show(string $invoice): JsonResponse
    {
        return ResponseHelper::success(new InvoiceResource($this->service->findById($invoice)));
    }

    public function store(InvoiceRequest $request): JsonResponse
    {
        $invoice = $this->service->create($request->validated(), $request->user()->id);

        return ResponseHelper::success(new InvoiceResource($invoice), code: 201);
    }

    public function update(InvoiceRequest $request, string $invoice): JsonResponse
    {
        $updated = $this->service->update($invoice, $request->validated(), $request->user()->id);

        return ResponseHelper::success(new InvoiceResource($updated));
    }

    public function issue(IssueInvoiceRequest $request, string $invoice): JsonResponse
    {
        $issued = $this->service->issue(
            $invoice,
            (int) $request->validated('invoice_template_id'),
            $request->validated('issuer_snapshot'),
            $request->user()->id,
        );

        return ResponseHelper::success(new InvoiceResource($issued));
    }

    public function destroy(string $invoice): JsonResponse
    {
        $this->service->delete($invoice);

        return ResponseHelper::success();
    }
}
