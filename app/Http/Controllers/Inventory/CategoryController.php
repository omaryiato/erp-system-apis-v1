<?php

namespace App\Http\Controllers\Inventory;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\Category\AddNewCategory;
use App\Http\Requests\Inventory\Category\UpdateCategory;
use App\Http\Resources\Inventory\CategoryResource;
use App\Models\Inventory\Category;
use App\Services\Inventory\CategoryService;
use Symfony\Component\HttpFoundation\Response;

class CategoryController extends Controller
{
    public function __construct(
        private CategoryService $service
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            CategoryResource::collection($this->service->getAll()),
            ResponseHelper::message('api.category_index'),
            Response::HTTP_OK
        );
    }

    public function store(AddNewCategory $request)
    {

        return ResponseHelper::success(
            new CategoryResource($this->service->create(
                            $request->validated()
                        )),
            ResponseHelper::message('api.category_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(Category $category)
    {
        return ResponseHelper::success(
            new CategoryResource($this->service->getDetails($category)),
            ResponseHelper::message('api.category_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        UpdateCategory $request,
        Category $category
    ) {

        return ResponseHelper::success(
            new CategoryResource(
                $this->service->update(
                        $category,
                        $request->validated()
                    )),
            ResponseHelper::message('api.category_update'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(Category $category)
    {
        return ResponseHelper::success(
            $this->service->delete($category),
            ResponseHelper::message('api.category_destroy'),
            Response::HTTP_CREATED
        );
    }
}
