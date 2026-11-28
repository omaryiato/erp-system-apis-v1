<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Http\Requests\Asset\Expense\AddNewExpense;
use App\Http\Requests\Asset\Expense\UpdateExpense;
use App\Services\Asset\AssetExpenseService;
use Illuminate\Http\JsonResponse;
use App\Models\Asset\AssetExpense;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\ResponseHelper;
use App\Http\Resources\Asset\AssetExpenseResource;

class AssetExpenseController extends Controller
{
    protected AssetExpenseService $service;

    public function __construct(
        AssetExpenseService $service
    ) {
        $this->service = $service;
    }

    public function index()
    {
        return ResponseHelper::success(
            AssetExpenseResource::collection($this->service->getAll()),
            ResponseHelper::message('api.asset_expense_index'),
            Response::HTTP_OK
        );
    }

    public function show(AssetExpense $assetExpense)
    {
        return ResponseHelper::success(
            new AssetExpenseResource($this->service->getDetails($assetExpense)),
            ResponseHelper::message('api.asset_expense_show'),
            Response::HTTP_OK
        );
    }




    public function store(
        AddNewExpense $request
    ) {
        return ResponseHelper::success(
            new AssetExpenseResource( $this->service->create(
                $request->validated()
            )),
            ResponseHelper::message('api.asset_expense_store'),
            Response::HTTP_CREATED
        );

    }

    public function update(
        UpdateExpense $request,
        AssetExpense $assetExpense
    ) {

        return ResponseHelper::success(
            new AssetExpenseResource(
                $this->service->update(
                $assetExpense,
                $request->validated()
            )),
            ResponseHelper::message('api.asset_expense_update'),
            Response::HTTP_CREATED
        );

    }

    public function destroy(AssetExpense $assetExpense)
    {
        return ResponseHelper::success(
            $this->service->delete($assetExpense),
            ResponseHelper::message('api.asset_expense_destroy'),
            Response::HTTP_CREATED
        );
    }

}
