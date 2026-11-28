<?php

namespace App\Http\Controllers\Inventory;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\Purchase\AddNewPurchase;
use App\Http\Requests\Inventory\Purchase\ReportPurchases;
use App\Http\Requests\Inventory\Purchase\UpdatePurchase;
use App\Http\Resources\Inventory\PurchaseResource;
use App\Http\Resources\Inventory\Reports\PurchaseReportResource;
use App\Models\Inventory\Purchase;
use App\Services\Inventory\PurchaseService;
use Symfony\Component\HttpFoundation\Response;

class PurchaseController extends Controller
{
    public function __construct(
        private PurchaseService $service
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            PurchaseResource::collection($this->service->getAll()),
            ResponseHelper::message('api.purchase_index'),
            Response::HTTP_OK
        );
    }

    public function store(
        AddNewPurchase $request
    ) {

        return ResponseHelper::success(
            new PurchaseResource($this->service->create(
                $request->validated()
            )),
            ResponseHelper::message('api.purchase_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(Purchase $purchase)
    {
        return ResponseHelper::success(
            new PurchaseResource($this->service->getDetails($purchase)),
            ResponseHelper::message('api.purchase_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        UpdatePurchase $request,
        Purchase $purchase
    ) {

        return ResponseHelper::success(
            new PurchaseResource(
                $this->service->update(
                    $purchase,
                    $request->validated()
                )),
            ResponseHelper::message('api.purchase_update'),
            Response::HTTP_CREATED
        );

    }

    public function destroy(Purchase  $purchase)
    {

        return ResponseHelper::success(
            $this->service->delete($purchase),
            ResponseHelper::message('api.purchase_destroy'),
            Response::HTTP_CREATED
        );
    }

    public function purchasesReport(
        ReportPurchases $request
    ) {
        return ResponseHelper::success(
            new PurchaseReportResource(
                $this->service->purchasesReport(
                    $request->filters()
                )
            ),
            ResponseHelper::message('api.purchases_report'),
            Response::HTTP_OK
        );
    }


}
