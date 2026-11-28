<?php

namespace App\Http\Controllers\Attendance;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\EmployeeTransactionRequest;
use App\Http\Resources\Attendance\EmployeeTransactionResource;
use App\Models\Attendance\Employee;
use App\Models\Attendance\EmployeeTransaction;
use App\Services\Attendance\EmployeeTransactionService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmployeeTransactionController extends Controller
{
    public function __construct(
        protected EmployeeTransactionService $service
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            EmployeeTransactionResource::collection(
                $this->service->getAll()
            ),
            ResponseHelper::message('api.employee_transaction_index'),
            Response::HTTP_OK
        );
    }

    public function store(
        EmployeeTransactionRequest $request
    ) {

        $transaction = $this->service->create(
            $request->validated()
        );


        return ResponseHelper::success(
            new EmployeeTransactionResource(
                $transaction
            ),
            ResponseHelper::message('api.employee_transaction_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(
        EmployeeTransaction $transaction
    ) {
        return ResponseHelper::success(
            new EmployeeTransactionResource(
                    $transaction
                ),
            ResponseHelper::message('api.employee_transaction_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        EmployeeTransactionRequest $request,
        EmployeeTransaction $transaction
    ) {

        $transaction = $this->service->update(
            $transaction,
            $request->validated()
        );

        return ResponseHelper::success(
            new EmployeeTransactionResource(
                $transaction
            ),
            ResponseHelper::message('api.employee_transaction_update'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(
        EmployeeTransaction $transaction
    ) {

        return ResponseHelper::success(
            $this->service->delete($transaction),
            ResponseHelper::message('api.employee_transaction_destroy'),
            Response::HTTP_CREATED
        );
    }

    public function employeeTransactions(
        Request $request,
        Employee $employee
    ) {

        $transactions = $this->service
            ->employeeTransactions(
                $employee,
                $request->from,
                $request->to
            );

        return ResponseHelper::success(
            EmployeeTransactionResource::collection(
                    $transactions
                ),
            ResponseHelper::message('api.employee_transactions'),
            Response::HTTP_OK
        );
    }
}
