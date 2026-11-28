<?php

namespace App\Http\Controllers\Inventory;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\Revenue\AddNewRevenue;
use App\Http\Requests\Inventory\Revenue\ReportRevenues;
use App\Http\Requests\Inventory\Revenue\UpdateRevenue;
use App\Http\Resources\Inventory\Reports\RevenueReportResource;
use App\Http\Resources\Inventory\RevenueResource;
use App\Models\Inventory\Revenue;
use App\Services\Inventory\RevenueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RevenueController extends Controller
{
    public function __construct(
        private RevenueService $service
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            RevenueResource::collection($this->service->getAll()),
            ResponseHelper::message('api.revenue_index'),
            Response::HTTP_OK
        );
    }

    public function store(
        AddNewRevenue $request
    ) {

        return ResponseHelper::success(
            new RevenueResource($this->service->create(
                    $request->validated(),
                    $request->user()->id
                )),
            ResponseHelper::message('api.revenue_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(Revenue $revenue)
    {

        return ResponseHelper::success(
            new RevenueResource($this->service->getDetails($revenue)),
            ResponseHelper::message('api.revenue_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        UpdateRevenue $request,
        Revenue $revenue
    ) {

        return ResponseHelper::success(
            new RevenueResource(
                $this->service->update(
                    $revenue,
                    $request->validated(),
                    $request->user()->id
                )),
            ResponseHelper::message('api.revenue_update'),
            Response::HTTP_CREATED
        );

    }

    public function destroy(Revenue $revenue)
    {

        return ResponseHelper::success(
            $this->service->delete($revenue),
            ResponseHelper::message('api.revenue_destroy'),
            Response::HTTP_CREATED
        );
    }


    public function revenuesReport(
        ReportRevenues $request
    ) {
        return ResponseHelper::success(
            new RevenueReportResource(
                $this->service->revenuesReport(
                    $request->filters()
                )
            ),
            ResponseHelper::message('api.revenues_report'),
            Response::HTTP_OK
        );
    }

}
