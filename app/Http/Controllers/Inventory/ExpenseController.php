<?php

namespace App\Http\Controllers\Inventory;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\Expense\UpdateExpense;
use App\Http\Requests\Inventory\Expense\AddNewExpense;
use App\Http\Requests\Inventory\Expense\ReportExpenses;
use App\Http\Resources\Inventory\ExpenseResource;
use App\Http\Resources\Inventory\Reports\ExpenseReportResource;
use App\Models\Inventory\Expense;
use App\Services\Inventory\ExpenseService;
use Symfony\Component\HttpFoundation\Response;

class ExpenseController extends Controller
{
    public function __construct(
        private ExpenseService $service
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            ExpenseResource::collection($this->service->getAll()),
            ResponseHelper::message('api.expense_index'),
            Response::HTTP_OK
        );
    }

    public function store(
        AddNewExpense $request
    ) {

        return ResponseHelper::success(
            new ExpenseResource($this->service->create(
                    $request->validated(),
                    $request->user()->id
                )),
            ResponseHelper::message('api.expense_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(Expense $expense)
    {

        return ResponseHelper::success(
            new ExpenseResource($this->service->getDetails($expense)),
            ResponseHelper::message('api.expense_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        UpdateExpense $request,
        Expense $expense
    ) {

        return ResponseHelper::success(
            new ExpenseResource(
                $this->service->update(
                    $expense,
                    $request->validated(),
                    $request->user()->id
                )),
            ResponseHelper::message('api.expense_update'),
            Response::HTTP_CREATED
        );

    }

    public function destroy(Expense $expense)
    {

        return ResponseHelper::success(
            $this->service->delete($expense),
            ResponseHelper::message('api.expense_destroy'),
            Response::HTTP_CREATED
        );
    }

    public function expensesReport(
        ReportExpenses $request
    ) {
        return ResponseHelper::success(
            new ExpenseReportResource(
                $this->service->expensesReport(
                    $request->filters()
                )
            ),
            ResponseHelper::message('api.expenses_report'),
            Response::HTTP_OK
        );
    }
}
