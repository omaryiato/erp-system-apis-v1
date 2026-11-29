<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\PartyRequest;
use App\Http\Resources\PartyResource;
use App\Models\Party;
use App\Services\PartyService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class PartyController extends Controller
{
    public function __construct(private PartyService $service) {}

    public function index(): JsonResponse
    {
        return ResponseHelper::success(PartyResource::collection($this->service->getAll()));
    }

    public function show(Party $party): JsonResponse
    {
        return ResponseHelper::success(new PartyResource($this->service->findById($party->id)));
    }

    public function store(PartyRequest $request): JsonResponse
    {
        $party = $this->service->create($request->validated(), $request->user()->id);

        return ResponseHelper::success(new PartyResource($party), code: Response::HTTP_CREATED);
    }

    public function update(PartyRequest $request, Party $party): JsonResponse
    {
        $party = $this->service->update($party, $request->validated(), $request->user()->id);

        return ResponseHelper::success(new PartyResource($party));
    }

    public function destroy(Party $party): JsonResponse
    {
        $this->service->delete($party->id);

        return ResponseHelper::success();
    }
}
