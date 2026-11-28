<?php

namespace App\Http\Controllers\Inventory;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\Project\AddNewProject;
use App\Http\Requests\Inventory\Project\ReportProjects;
use App\Http\Requests\Inventory\Project\UpdateProject;
use App\Http\Resources\Inventory\ProjectResource;
use App\Http\Resources\Inventory\Reports\ProjectReportResource;
use App\Models\Inventory\Project;
use App\Services\Inventory\ProjectService;
use Symfony\Component\HttpFoundation\Response;

class ProjectController extends Controller
{
    public function __construct(
        private ProjectService $service
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            ProjectResource::collection($this->service->getAll()),
            ResponseHelper::message('api.project_index'),
            Response::HTTP_OK
        );
    }

    public function store(
        AddNewProject $request
    ) {

        return ResponseHelper::success(
            new ProjectResource($this->service->create(
                $request->validated()
            )),
            ResponseHelper::message('api.project_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(Project $project)
    {
        return ResponseHelper::success(
            new ProjectResource($this->service->getDetails($project)),
            ResponseHelper::message('api.project_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        UpdateProject $request,
        Project $project
    ) {

        return ResponseHelper::success(
            new ProjectResource(
                $this->service->update(
                    $project,
                    $request->validated()
                )),
            ResponseHelper::message('api.project_update'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(Project $project)
    {

        return ResponseHelper::success(
            $this->service->delete($project),
            ResponseHelper::message('api.project_destroy'),
            Response::HTTP_CREATED
        );
    }

    public function projectsReport(
        ReportProjects $request
    ) {
        return ResponseHelper::success(
            new ProjectReportResource(
                $this->service->projectsReport(
                    $request->filters()
                )
            ),
            ResponseHelper::message('api.projects_report'),
            Response::HTTP_OK
        );
    }
}
