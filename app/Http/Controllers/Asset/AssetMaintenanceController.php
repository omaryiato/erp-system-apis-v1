<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\Maintenance\AddNewMaintenance;
use App\Http\Requests\Asset\Maintenance\UpdateMaintenance;
use App\Services\Asset\AssetMaintenanceService;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Asset\AssetMaintenanceResource;
use App\Models\Asset\AssetMaintenance;
use Symfony\Component\HttpFoundation\Response;

class AssetMaintenanceController extends Controller
{
    protected AssetMaintenanceService $service;

    public function __construct(
        AssetMaintenanceService $service
    ) {
        $this->service = $service;
    }

    public function index()
    {
        return ResponseHelper::success(
            AssetMaintenanceResource::collection($this->service->getAll()),
            ResponseHelper::message('api.asset_maintenance_index'),
            Response::HTTP_OK
        );
    }

    public function show(AssetMaintenance $assetMaintenance)
    {
        return ResponseHelper::success(
            new AssetMaintenanceResource($this->service->getDetails($assetMaintenance)),
            ResponseHelper::message('api.asset_maintenance_show'),
            Response::HTTP_OK
        );
    }

    public function store(
        AddNewMaintenance $request
    ) {

        return ResponseHelper::success(
            new AssetMaintenanceResource( $this->service->create(
                $request->validated()
            )),
            ResponseHelper::message('api.asset_maintenance_store'),
            Response::HTTP_CREATED
        );

    }

    public function update(
        UpdateMaintenance $request,
        AssetMaintenance $assetMaintenance
    ) {


        return ResponseHelper::success(
            new AssetMaintenanceResource(
                $this->service->update(
                $assetMaintenance,
                $request->validated()
            )),
            ResponseHelper::message('api.asset_maintenance_update'),
            Response::HTTP_CREATED
        );
    }


    public function destroy(AssetMaintenance $assetMaintenance)
    {
        return ResponseHelper::success(
            $this->service->delete($assetMaintenance),
            ResponseHelper::message('api.asset_maintenance_destroy'),
            Response::HTTP_CREATED
        );
    }

}
