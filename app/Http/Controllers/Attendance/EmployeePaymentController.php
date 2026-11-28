<?php

namespace App\Http\Controllers\Attendance;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\EmployeePaymentRequest;
use App\Http\Resources\Attendance\EmployeePaymentResource;
use App\Models\Attendance\Employee;
use App\Models\Attendance\EmployeePayment;
use App\Services\Attendance\EmployeePaymentService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmployeePaymentController extends Controller
{
    public function __construct(
        protected EmployeePaymentService $service
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            EmployeePaymentResource::collection(
                $this->service->getAll()
            ),
            ResponseHelper::message('api.employee_payment_index'),
            Response::HTTP_OK
        );
    }

    public function store(
        EmployeePaymentRequest $request
    ) {

        $payment = $this->service->create(
            $request->validated()
        );


        return ResponseHelper::success(
            new EmployeePaymentResource(
                $payment
            ),
            ResponseHelper::message('api.employee_payment_store'),
            Response::HTTP_CREATED
        );

    }

    public function show(
        EmployeePayment $payment
    ) {

        return ResponseHelper::success(
            new EmployeePaymentResource(
                    $payment
                ),
            ResponseHelper::message('api.employee_payment_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        EmployeePaymentRequest $request,
        EmployeePayment $payment
    ) {

        $payment = $this->service->update(
            $payment,
            $request->validated()
        );

        return ResponseHelper::success(
            new EmployeePaymentResource(
                $payment
            ),
            ResponseHelper::message('api.employee_payment_update'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(
        EmployeePayment $payment
    ) {
        return ResponseHelper::success(
            $this->service->delete($payment),
            ResponseHelper::message('api.employee_payment_destroy'),
            Response::HTTP_CREATED
        );
    }

    public function employeePayments(
        Request $request,
        Employee $employee
    ) {

        $payments = $this->service
            ->employeePayments(
                $employee,
                $request->from,
                $request->to
            );

        return ResponseHelper::success(
            EmployeePaymentResource::collection(
                    $payments
                ),
            ResponseHelper::message('api.employee_payments'),
            Response::HTTP_OK
        );
    }
}
