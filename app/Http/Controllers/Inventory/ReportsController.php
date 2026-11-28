<?php

namespace App\Http\Controllers\Inventory;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\Reports\OperationReport;
use App\Http\Requests\Inventory\Reports\ReportFilterRequest;
use App\Http\Resources\Inventory\CashTransactionResource;
use App\Http\Resources\Inventory\Reports\CashFlowResource;
use App\Http\Resources\Inventory\Reports\FinancialSummaryResource;
use App\Http\Resources\Inventory\Reports\MonthlyFinancialResource;
use App\Http\Resources\Inventory\Reports\OperationReportResource;
use App\Http\Resources\Inventory\Reports\OutstandingExpenseResource;
use App\Http\Resources\Inventory\Reports\OutstandingRevenueResource;
use App\Services\Inventory\ReportService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ReportsController extends Controller
{
    public function __construct(
        private ReportService $service
    ) {}


    /*
    |--------------------------------------------------------------------------
    | Operation Report
    |--------------------------------------------------------------------------
    */

    public function operationReport(
        OperationReport $request
    ) {
        return ResponseHelper::success(
            new OperationReportResource(
                $this->service->operationReport(
                    $request->filters()
                )
            ),
            ResponseHelper::message('api.operation_report'),
            Response::HTTP_OK
        );
    }



    /*
    |--------------------------------------------------------------------------
    | Financial Summary
    |--------------------------------------------------------------------------
    */

    public function financialSummary(ReportFilterRequest $request)
    {
        return FinancialSummaryResource::make(
            $this->service->financialSummary($request->filters())
        )->additional(['message' => ResponseHelper::message('api.financial_summary')]);
    }


    /*
    |--------------------------------------------------------------------------
    | Cash Flow
    |--------------------------------------------------------------------------
    */

    public function cashFlow(
        ReportFilterRequest $request
    ) {
        return CashFlowResource::make(
            $this->service->cashFlow(
                $request->filters()
            )
        )->additional(['message' => ResponseHelper::message('api.cash_flow')]);
    }







    /*
    |--------------------------------------------------------------------------
    | Outstanding Expenses
    |--------------------------------------------------------------------------
    */

    public function outstandingExpenses(
        ReportFilterRequest $request
    ) {
        return OutstandingExpenseResource::collection(
            $this->service->outstandingExpenses(
                $request->filters()
            )
        )->additional(['message' => ResponseHelper::message('api.outstanding_expenses')]);
    }

    /*
    |--------------------------------------------------------------------------
    | Outstanding Revenues
    |--------------------------------------------------------------------------
    */

    public function outstandingRevenues(
        ReportFilterRequest $request
    ) {
        return OutstandingRevenueResource::collection(
            $this->service->outstandingRevenues(
                $request->filters()
            )
        )->additional(['message' => ResponseHelper::message('api.outstanding_revenues')]);
    }

    /*
    |--------------------------------------------------------------------------
    | Cash Transactions
    |--------------------------------------------------------------------------
    */

    public function cashTransactions(
        ReportFilterRequest $request
    ) {
        return CashTransactionResource::collection(
            $this->service->cashTransactions(
                $request->filters(),
                $request->integer('per_page', 20)
            )
        )->additional(['message' => ResponseHelper::message('api.cash_transactions')]);
    }

    /*
    |--------------------------------------------------------------------------
    | Monthly Financial
    |--------------------------------------------------------------------------
    */

    public function monthlyFinancial(
        ReportFilterRequest $request
    ) {
        return MonthlyFinancialResource::collection(
            $this->service->monthlyFinancial(
                $request->filters()
            )
        )->additional(['message' => ResponseHelper::message('api.monthly_financial')]);
    }
}
