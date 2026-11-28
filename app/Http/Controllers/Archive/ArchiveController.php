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
            ['ar' => 'تم جلب قائمة الأرشيف.', 'en' => 'Archive records retrieved.'],
        );
    }

    public function store(StoreArchiveRequest $request): JsonResponse
    {
        return ResponseHelper::success(
            ArchiveResource::make($this->service->create($request->validated())),
            ['ar' => 'تم إنشاء سجل الأرشيف.', 'en' => 'Archive record created.'],
            201,
        );
    }

    public function show(string $archive): JsonResponse
    {
        return ResponseHelper::success(
            ArchiveResource::make($this->service->findById($archive)),
            ['ar' => 'تم جلب سجل الأرشيف.', 'en' => 'Archive record retrieved.'],
        );
    }

    public function update(UpdateArchiveRequest $request, string $archive): JsonResponse
    {
        return ResponseHelper::success(
            ArchiveResource::make($this->service->update($archive, $request->validated(), $request->isMethod('PUT'))),
            ['ar' => 'تم تحديث سجل الأرشيف.', 'en' => 'Archive record updated.'],
        );
    }

    public function destroy(string $archive): JsonResponse
    {
        return ResponseHelper::success(
            ArchiveResource::make($this->service->delete($archive)),
            ['ar' => 'تم حذف سجل الأرشيف.', 'en' => 'Archive record deleted.'],
        );
    }
}
