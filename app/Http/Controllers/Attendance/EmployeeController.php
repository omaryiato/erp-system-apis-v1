<?php

namespace App\Http\Controllers\Attendance;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\EmployeeRequest;
use App\Http\Resources\Attendance\EmployeeResource;
use App\Models\Attendance\Employee;
use App\Services\Attendance\EmployeeService;
use Symfony\Component\HttpFoundation\Response;

class EmployeeController extends Controller
{
    public function __construct(
        protected EmployeeService $service
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            EmployeeResource::collection($this->service->all()),
            ResponseHelper::message('api.employee_index'),
            Response::HTTP_OK
        );
    }

    public function store(EmployeeRequest $request)
    {

        $employee = $this->service->create(
                $request->validated()
            );
        return ResponseHelper::success(
            new EmployeeResource($employee),
            ResponseHelper::message('api.employee_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(Employee $employee)
    {
        return ResponseHelper::success(
            new EmployeeResource($employee),
            ResponseHelper::message('api.employee_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        EmployeeRequest $request,
        Employee $employee
    ) {


        return ResponseHelper::success(
            new EmployeeResource($this->service->update(
                $employee,
                $request->validated()
            )),
            ResponseHelper::message('api.employee_update'),
            Response::HTTP_CREATED
        );

    }

    public function destroy(Employee $employee)
    {
        return ResponseHelper::success(
            $this->service->delete($employee),
            ResponseHelper::message('api.employee_destroy'),
            Response::HTTP_CREATED
        );
    }
}
