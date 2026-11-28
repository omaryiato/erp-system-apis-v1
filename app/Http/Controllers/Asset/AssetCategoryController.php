<?php

namespace App\Http\Controllers\Asset;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\Category\AddNewCategory;
use App\Http\Requests\Asset\Category\UpdateCategory;
use App\Http\Resources\Asset\AssetCategoryResource;
use App\Models\Asset\AssetCategory;
use App\Services\Asset\AssetCategoryService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AssetCategoryController extends Controller
{
    protected AssetCategoryService $service;

    public function __construct(
        AssetCategoryService $service
    ) {
        $this->service = $service;
    }

    public function index()
    {

        return ResponseHelper::success(
            AssetCategoryResource::collection($this->service->getAll()),
            ResponseHelper::message('api.asset_category_index'),
            Response::HTTP_OK
        );
    }

    public function show(AssetCategory $assetCategory)
    {
        return ResponseHelper::success(
            new AssetCategoryResource($this->service->getDetails($assetCategory)),
            ResponseHelper::message('api.asset_category_show'),
            Response::HTTP_OK
        );
    }

    public function store(
        AddNewCategory $request
    ) {

        return ResponseHelper::success(
            new AssetCategoryResource( $this->service->create(
                $request->validated()
            )),
            ResponseHelper::message('api.asset_category_store'),
            Response::HTTP_CREATED
        );
    }

    public function update(
        UpdateCategory $request,
        AssetCategory $assetCategory
    ) {

        return ResponseHelper::success(
            new AssetCategoryResource(
                $this->service->update(
                $assetCategory,
                $request->validated()
            )),
            ResponseHelper::message('api.asset_category_update'),
            Response::HTTP_CREATED
        );

    }

    public function destroy(AssetCategory $assetCategory)
    {
        return ResponseHelper::success(
            $this->service->delete($assetCategory),
            ResponseHelper::message('api.asset_category_destroy'),
            Response::HTTP_CREATED
        );
    }
}
