<?php

namespace App\Http\Controllers\Document;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Document\AddNewDocumentCategory;
use App\Http\Requests\Document\UpdateDocumentCategory;
use App\Http\Resources\Document\DocumentCategoryResource;
use App\Models\Document\DocumentCategory;
use App\Services\Document\DocumentCategoryService;
use Symfony\Component\HttpFoundation\Response;

class DocumentCategoryController extends Controller
{
    public function __construct(
        protected DocumentCategoryService $service
    ) {
    }

    public function index()
    {
        return ResponseHelper::success(
            DocumentCategoryResource::collection($this->service->getAll()),
            ResponseHelper::message('api.document_category_index'),
            Response::HTTP_OK
        );
    }

    public function store(
        AddNewDocumentCategory $request
    ) {
        return ResponseHelper::success(
            new DocumentCategoryResource($this->service->create(
                            $request->validated()
                        )),
            ResponseHelper::message('api.document_category_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(DocumentCategory $documentCategory)
    {
        return ResponseHelper::success(
            new DocumentCategoryResource($this->service->getDetails($documentCategory)),
            ResponseHelper::message('api.document_category_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        UpdateDocumentCategory $request,
        DocumentCategory $documentCategory
    ) {

        return ResponseHelper::success(
            new DocumentCategoryResource(
                $this->service->update(
                        $documentCategory,
                        $request->validated()
                    )),
            ResponseHelper::message('api.document_category_update'),
            Response::HTTP_CREATED
        );

    }

    public function destroy(DocumentCategory $documentCategory)
    {
        return ResponseHelper::success(
            $this->service->delete($documentCategory),
            ResponseHelper::message('api.document_category_destroy'),
            Response::HTTP_CREATED
        );
    }
}
