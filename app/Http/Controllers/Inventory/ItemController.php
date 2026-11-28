<?php

namespace App\Http\Controllers\Inventory;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\Item\AddNewItem;
use App\Http\Requests\Inventory\Item\UpdateItem;
use App\Http\Resources\Inventory\ItemResource;
use App\Http\Resources\Inventory\ItemSnapshotResource;
use App\Models\Inventory\Item;
use App\Services\Inventory\ItemService;
use App\Services\Inventory\ItemSnapshotService;
use Symfony\Component\HttpFoundation\Response;

class ItemController extends Controller
{
    public function __construct(
        private ItemService $service,
        private ItemSnapshotService $snapshotService
    ) {}

    public function index()
    {
        return ResponseHelper::success(
            ItemResource::collection($this->service->getAll()),
            ResponseHelper::message('api.item_index'),
            Response::HTTP_OK
        );
    }

    public function store(
        AddNewItem $request
    ) {

        return ResponseHelper::success(
            new ItemResource($this->service->create(
                    $request->validated()
                )),
            ResponseHelper::message('api.item_store'),
            Response::HTTP_CREATED
        );
    }

    public function show(Item $item)
    {
        return ResponseHelper::success(
            new ItemResource($this->service->getDetails($item)),
            ResponseHelper::message('api.item_show'),
            Response::HTTP_OK
        );

    }

    public function update(
        UpdateItem $request,
        Item $item
    ) {


        return ResponseHelper::success(
            new ItemResource(
                $this->service->update(
                    $item,
                    $request->validated()
                )),
            ResponseHelper::message('api.item_update'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(Item $item)
    {
        return ResponseHelper::success(
            $this->service->delete($item),
            ResponseHelper::message('api.item_destroy'),
            Response::HTTP_CREATED
        );
    }

    public function snapshots(
        Item $item
    ) {

        return ResponseHelper::success(
            ItemSnapshotResource::collection(
                $this->snapshotService->getSnapshots($item->id)
            ),
            ResponseHelper::message('api.snapshots'),
            Response::HTTP_OK
        );
    }
}
