<?php

declare(strict_types=1);

namespace App\Http\Controllers\Archive;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Archive\StoreArchiveRequest;
use App\Http\Requests\Archive\UpdateArchiveRequest;
use App\Http\Resources\Archive\ArchiveResource;
use App\Services\Archive\ArchiveService;
use Illuminate\Http\JsonResponse;

class ArchiveController extends Controller
{
    public function __construct(private readonly ArchiveService $service) {}

    public function index(): JsonResponse
    {
        $collection = ArchiveResource::collection($this->service->getAll());

        return ResponseHelper::success(
            $collection->response()->getData(true),
            ResponseHelper::message('api.archive_index'),
        );
    }

    public function store(StoreArchiveRequest $request): JsonResponse
    {
        return ResponseHelper::success(
            ArchiveResource::collection($this->service->createMany($request->validated('archives'))),
            ResponseHelper::message('api.archive_store'),
            201,
        );
    }

    public function show(string $archive): JsonResponse
    {
        return ResponseHelper::success(
            ArchiveResource::make($this->service->findById($archive)),
            ResponseHelper::message('api.archive_show'),
        );
    }

    public function update(UpdateArchiveRequest $request, string $archive): JsonResponse
    {
        return ResponseHelper::success(
            ArchiveResource::make($this->service->update($archive, $request->validated(), $request->isMethod('PUT'))),
            ResponseHelper::message('api.archive_update'),
        );
    }

    public function destroy(string $archive): JsonResponse
    {
        return ResponseHelper::success(
            ArchiveResource::make($this->service->delete($archive)),
            ResponseHelper::message('api.archive_destroy'),
        );
    }
}
