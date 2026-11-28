<?php

namespace App\Http\Controllers\Inventory;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\Category\AddNewCategory;
use App\Http\Requests\Inventory\Category\UpdateCategory;
use App\Http\Resources\Inventory\ExpensesCategoryResource;
use App\Models\Inventory\ExpensesCategory;
use App\Services\Inventory\ExpensesCategoryService;
use Symfony\Component\HttpFoundation\Response;

class ExpensesCategoryController extends Controller
{
    public function __construct(
        private ExpensesCategoryService $service
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            ExpensesCategoryResource::collection($this->service->getAll()),
            ResponseHelper::message('api.expenses_category_index'),
            Response::HTTP_OK
        );
    }

    public function store(AddNewCategory $request)
    {

        return ResponseHelper::success(
            new ExpensesCategoryResource($this->service->create(
                            $request->validated()
                        )),
            ResponseHelper::message('api.expenses_category_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(ExpensesCategory $expensesCategory)
    {
        return ResponseHelper::success(
            new ExpensesCategoryResource($this->service->getDetails($expensesCategory)),
            ResponseHelper::message('api.expenses_category_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        UpdateCategory $request,
        ExpensesCategory $expensesCategory
    ) {

        return ResponseHelper::success(
            new ExpensesCategoryResource(
                $this->service->update(
                        $expensesCategory,
                        $request->validated()
                    )),
            ResponseHelper::message('api.expenses_category_update'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(ExpensesCategory $expensesCategory)
    {
        return ResponseHelper::success(
            $this->service->delete($expensesCategory),
            ResponseHelper::message('api.expenses_category_destroy'),
            Response::HTTP_CREATED
        );
    }
}
