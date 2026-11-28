<?php

namespace App\Http\Controllers\Document;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Document\AddNewDocument;
use App\Http\Requests\Document\UpdateDocument;
use App\Http\Resources\Document\DocumentResource;
use App\Http\Resources\Document\DocumentVersionResource;
use App\Models\Document\Document;
use App\Models\Document\DocumentVersion;
use App\Services\Document\DocumentService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DocumentController extends Controller
{
    public function __construct(
        protected DocumentService $service
    ) {
    }

    public function index()
    {
        return ResponseHelper::success(
            DocumentResource::collection($this->service->getAll()),
            ResponseHelper::message('api.document_index'),
            Response::HTTP_OK
        );
    }

    public function store(
        AddNewDocument $request
    ) {

        return ResponseHelper::success(
            new DocumentResource($this->service->create(
                            $request->validated(),
                            $request,
                            $request->user()->id
                        )),
            ResponseHelper::message('api.document_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(Document $document)
    {
        return ResponseHelper::success(
            new DocumentResource($this->service->getDetails($document)),
            ResponseHelper::message('api.document_show'),
            Response::HTTP_OK
        );
    }

    public function update(
        UpdateDocument $request,
        Document $document
    ) {
        return ResponseHelper::success(
            new DocumentResource(
                $this->service->update(
                        $document,
                        $request->validated(),
                        $request,
                        $request->user()->id
                    )),
            ResponseHelper::message('api.document_update'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(Request $request, Document $document)
    {
        return ResponseHelper::success(
            $this->service->delete($document, $request->user()->id),
            ResponseHelper::message('api.document_destroy'),
            Response::HTTP_CREATED
        );
    }

    public function getDocumentVersion(
    Document $document,
    DocumentVersion $documentVersion
    ) {
        $file = $this->service->getDocumentVersion(
            $document,
            $documentVersion
        );

        return response()->download($file['path'], $file['file_name'], [
            'Content-Type' => 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    // public function uploadVersion(
    //     DocumentVersionRequest $request,
    //     Document $document
    // ) {
    //     return ResponseHelper::success(
    //             new DocumentVersionResource( $this->service->uploadVersion(
    //                 $document,
    //                 $request->file('file'),
    //                 $request->validated()['description'] ?? null
    //             )),
    //             [
    //                 'en' => trans('validation.delete_category', [], 'en'),
    //                 'ar' => trans('validation.delete_category', [], 'ar'),
    //             ],
    //             Response::HTTP_CREATED
    //         );
    // }
}
