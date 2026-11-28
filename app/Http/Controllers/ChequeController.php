<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\ChequeRequest;
use App\Http\Requests\UpdateChequeRequest;
use App\Http\Resources\ChequeResource;
use App\Models\Cheque;
use App\Services\ChequeService;
use Symfony\Component\HttpFoundation\Response;

class ChequeController extends Controller
{
    public function __construct(
        protected ChequeService $service
    ) {
    }

    public function index()
    {
        $cheques = $this->service->getAll();

        return ResponseHelper::success(
            ChequeResource::collection($cheques),
            ResponseHelper::message('api.cheque_index'),
        Response::HTTP_OK);

        // $cheques = $this->service->getAll(
        //     $request->only([
        //         'cheque_type',
        //         'status',
        //         'financial_account_id',
        //         'party_type',
        //         'party_id',
        //         'search',
        //         'from_date',
        //         'to_date',
        //     ])
        // );
    }

    public function store(ChequeRequest $request)
    {
        $cheque = $this->service->create(
            $request->validated()
        );

        return ResponseHelper::success(
            new ChequeResource($cheque),
            ResponseHelper::message('api.cheque_store'),
        Response::HTTP_CREATED);
    }

    public function show(Cheque $cheque)
    {
        return ResponseHelper::success(
            new ChequeResource($this->service->getDetails($cheque)),
            ResponseHelper::message('api.cheque_show'),
        Response::HTTP_OK);
    }

    public function update(
        UpdateChequeRequest $request,
        Cheque $cheque
    ) {

        return ResponseHelper::success(
            new ChequeResource(
                $this->service->update(
                $cheque,
                $request->validated()
            )),
            ResponseHelper::message('api.cheque_update'),
            Response::HTTP_CREATED
        );

    }

    public function destroy(Cheque $cheque)
    {

        return ResponseHelper::success(
            $this->service->delete($cheque),
            ResponseHelper::message('api.cheque_destroy'),
            Response::HTTP_CREATED
        );
    }
}
