<?php

namespace App\Http\Controllers\Attendance;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\AttendanceRequest;
use App\Http\Requests\Attendance\UpdateAttendance;
use App\Http\Resources\Attendance\AttendanceResource;
use App\Models\Attendance\Attendance;
use App\Models\Attendance\AttendanceHistory;
use App\Models\Attendance\Employee;
use App\Services\Attendance\AttendanceService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AttendanceController extends Controller
{
    public function __construct(
        protected AttendanceService $service
    ) {}


    public function index()
    {
        return ResponseHelper::success(
            AttendanceResource::collection($this->service->getAll()),
            ResponseHelper::message('api.attendance_index'),
            Response::HTTP_OK
        );

    }

    public function store(
        AttendanceRequest $request
    ) {

        $attendances = $this->service->createMany( $request->validated()['attendances'] );

        return ResponseHelper::success(
            AttendanceResource::collection($attendances),
            ResponseHelper::message('api.attendance_store'),
            Response::HTTP_CREATED
        );


    }


    // public function store(
    //     AttendanceRequest $request
    // ) {

    //     try {

    //         $attendance = $this->service->create(
    //         $request->validated());

    //         return ResponseHelper::success(
    //                 new AttendanceResource($attendance),
    //                 [
    //                     'en' => trans('validation.add_new_attendacne', [], 'en'),
    //                     'ar' => trans('validation.add_new_attendance', [], 'ar'),
    //                 ],
    //                 Response::HTTP_CREATED
    //             );
    //     } catch (Exception $exception) {
    //         return ResponseHelper::error(
    //             [
    //                 'en' => trans('validation.exception_error', [], 'en'),
    //                 'ar' => trans('validation.exception_error', [], 'ar'),
    //             ],
    //             $exception->getMessage(),
    //             500);
    //     }


    // }

    public function show(Attendance $attendance)
    {
        return ResponseHelper::success(
            new AttendanceResource($attendance),
            ResponseHelper::message('api.attendance_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        UpdateAttendance $request,
        Attendance $attendance
    ) {

        return ResponseHelper::success(
            new AttendanceResource(
                $this->service->update(
                    $attendance,
                    $request->validated()
                )),
            ResponseHelper::message('api.attendance_update'),
            Response::HTTP_CREATED
        );

    }

    public function destroy(
        Attendance $attendance
    ) {

        return ResponseHelper::success(
            $this->service->delete($attendance),
            ResponseHelper::message('api.attendance_destroy'),
            Response::HTTP_CREATED
        );
    }

    public function employeeAttendance(
        Request $request,
        Employee $employee
    ) {

        $attendance = $this->service
            ->employeeAttendance(
                $employee,
                $request->from,
                $request->to
            );

        return ResponseHelper::success(
            AttendanceResource::collection(
                    $attendance
                ),
            ResponseHelper::message('api.employee_attendance'),
            Response::HTTP_OK
        );

    }

    public function attendanceHistory()
    {
        return ResponseHelper::success(
            AttendanceResource::collection($this->service->getAllHistory()),
            ResponseHelper::message('api.attendance_history'),
            Response::HTTP_OK
        );

    }

    public function attendanceHistoryDetails(AttendanceHistory $attendanceHistory)
    {
        return ResponseHelper::success(
            new AttendanceResource($attendanceHistory),
            ResponseHelper::message('api.attendance_history_details'),
            Response::HTTP_OK
        );
    }

    public function employeeHistoryAttendance(
        Request $request,
        Employee $employee
    ) {

        $attendance = $this->service
            ->employeeHistoryAttendance(
                $employee,
                $request->from,
                $request->to
            );

        return ResponseHelper::success(
            AttendanceResource::collection(
                    $attendance
                ),
            ResponseHelper::message('api.employee_history_attendance'),
            Response::HTTP_OK
        );

    }





}
