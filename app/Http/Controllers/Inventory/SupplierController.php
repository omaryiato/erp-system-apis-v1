<?php

namespace App\Http\Controllers\Inventory;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\Supplier\AddNewSupplier;
use App\Http\Requests\Inventory\Supplier\ReportSuppliers;
use App\Http\Requests\Inventory\Supplier\UpdateSupplier;
use App\Http\Resources\Inventory\SupplierResource;
use App\Http\Resources\Inventory\Reports\SupplierReportResource;
use App\Models\Inventory\Supplier;
use App\Services\Inventory\SupplierService;
use Symfony\Component\HttpFoundation\Response;

class SupplierController extends Controller
{
    public function __construct(
        private SupplierService $service
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            SupplierResource::collection($this->service->getAll()),
            ResponseHelper::message('api.supplier_index'),
            Response::HTTP_OK
        );
    }

    public function store(
        AddNewSupplier $request
    ) {

        return ResponseHelper::success(
            new SupplierResource($this->service->create(
                $request->validated()
            )),
            ResponseHelper::message('api.supplier_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(Supplier $supplier)
    {
        return ResponseHelper::success(
            new SupplierResource($this->service->getDetails($supplier)),
            ResponseHelper::message('api.supplier_show'),
            Response::HTTP_OK
        );

    }

    public function update(
        UpdateSupplier $request,
        Supplier $supplier
    ) {

        return ResponseHelper::success(
            new SupplierResource(
                $this->service->update(
                    $supplier,
                    $request->validated()
                )),
            ResponseHelper::message('api.supplier_update'),
            Response::HTTP_CREATED
        );

    }

    public function destroy(Supplier $supplier)
    {

        return ResponseHelper::success(
            $this->service->delete($supplier),
            ResponseHelper::message('api.supplier_destroy'),
            Response::HTTP_CREATED
        );
    }

    public function suppliersReport(
        ReportSuppliers $request
    ) {
        return ResponseHelper::success(
            new SupplierReportResource(
                $this->service->suppliersReport(
                    $request->filters()
                )
            ),
            ResponseHelper::message('api.suppliers_report'),
            Response::HTTP_OK
        );
    }
}
