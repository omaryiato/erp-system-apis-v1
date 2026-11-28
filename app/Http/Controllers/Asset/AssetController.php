<?php

namespace App\Http\Controllers\Asset;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\Asset\AddNewAsset;
use App\Http\Requests\Asset\Asset\UpdateAsset;
use App\Http\Resources\Asset\AssetResource;
use App\Http\Resources\Asset\AssetSummaryResource;
use App\Models\Asset\Asset;
use App\Services\Asset\AssetService;
use Symfony\Component\HttpFoundation\Response;

class AssetController extends Controller
{
    protected AssetService $service;

    public function __construct(
        AssetService $service
    ) {
        $this->service = $service;
    }

    public function index()
    {
        return ResponseHelper::success(
            AssetResource::collection($this->service->getAll()),
            ResponseHelper::message('api.asset_index'),
            Response::HTTP_OK
        );
    }

    public function show(Asset $asset)
    {
        return ResponseHelper::success(
            new AssetResource($this->service->getDetails($asset)),
            ResponseHelper::message('api.asset_show'),
            Response::HTTP_OK
        );
    }


    public function store(
        AddNewAsset $request
    ) {

        return ResponseHelper::success(
            new AssetResource( $this->service->create(
                $request->validated()
            )),
            ResponseHelper::message('api.asset_store'),
            Response::HTTP_CREATED
        );
    }

    public function update(
        UpdateAsset $request,
        Asset $asset
    ) {

        return ResponseHelper::success(
            new AssetResource(
                $this->service->update(
                $asset,
                $request->validated()
            )),
            ResponseHelper::message('api.asset_update'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(Asset $asset)
    {
        return ResponseHelper::success(
            $this->service->delete($asset),
            ResponseHelper::message('api.asset_destroy'),
            Response::HTTP_CREATED
        );
    }

    public function assetsReport()
    {
        return ResponseHelper::success(
            new AssetSummaryResource($this->service->assetsReport()),
            ResponseHelper::message('api.assets_report'),
            Response::HTTP_CREATED
        );

    }



}
