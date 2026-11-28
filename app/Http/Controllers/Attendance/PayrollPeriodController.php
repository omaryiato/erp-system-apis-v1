<?php

namespace App\Http\Controllers\Attendance;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\PayrollPeriodRequest;
use App\Http\Resources\Attendance\PayrollPeriodResource;
use App\Models\Attendance\PayrollPeriod;
use App\Services\Attendance\PayrollPeriodService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PayrollPeriodController extends Controller
{
    public function __construct(
        protected PayrollPeriodService $service
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            PayrollPeriodResource::collection(
                $this->service->all()
            ),
            ResponseHelper::message('api.payroll_period_index'),
            Response::HTTP_CREATED
        );
    }

    public function store(
        PayrollPeriodRequest $request
    ) {

        $period = $this->service->create(
                $request->validated()
            );

        return ResponseHelper::success(
            new PayrollPeriodResource($period),
            ResponseHelper::message('api.payroll_period_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(PayrollPeriod $period)
    {
        return ResponseHelper::success(
            new PayrollPeriodResource(
                $period
            ),
            ResponseHelper::message('api.payroll_period_show'),
            Response::HTTP_OK
        );
    }

    public function close(PayrollPeriod $period)
    {
        $period = $this->service->close($period);

        return ResponseHelper::success(
            new PayrollPeriodResource($period),
            ResponseHelper::message('api.close'),
            Response::HTTP_CREATED
        );
    }

    public function report(
        Request $request,
        PayrollPeriod $period
    ) {

        $report = $this->service->report(
            $period,
            $request->integer('employee_id')
                ?: null
        );


        return ResponseHelper::success(
            [
                'period' => new PayrollPeriodResource($period),
                'data' => $report
            ],
            ResponseHelper::message('api.report'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(
        PayrollPeriod $period
    ) {

        return ResponseHelper::success(
            $this->service->delete($period),
            ResponseHelper::message('api.payroll_period_destroy'),
            Response::HTTP_CREATED
        );
    }
}
