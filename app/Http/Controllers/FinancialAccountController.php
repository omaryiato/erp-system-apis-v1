<?php

namespace App\Http\Controllers;

use App\Helpers\ResponseHelper;
use App\Http\Requests\FinancialAccountRequest;
use App\Http\Requests\UpdateFinancialAccount;
use App\Http\Resources\FinancialAccountResource;
use App\Http\Resources\FullReportResource;
use App\Models\FinancialAccount;
use App\Services\FinancialAccountService;
use Symfony\Component\HttpFoundation\Response;

class FinancialAccountController extends Controller
{
    public function __construct(
        protected FinancialAccountService $service
    ) {
    }

    public function index()
    {
        //  $request->only([
        //         'account_type',
        //         'is_active',
        //         'search',
        //     ])

        $accounts = $this->service->getAll();

        return ResponseHelper::success(
            FinancialAccountResource::collection($accounts),
            ResponseHelper::message('api.financial_account_index'),
        Response::HTTP_OK);
    }

    public function store(FinancialAccountRequest $request)
    {
        $account = $this->service->create(
            $request->validated()
        );

        return ResponseHelper::success(
            new FinancialAccountResource($account),
            ResponseHelper::message('api.financial_account_store'),
        Response::HTTP_CREATED);
    }

    public function show(FinancialAccount $account)
    {

        return ResponseHelper::success(
            new FinancialAccountResource($this->service->getDetails($account)),
            ResponseHelper::message('api.financial_account_show'),
        Response::HTTP_OK);
    }

    public function update(
        UpdateFinancialAccount $request,
        FinancialAccount $account
    ) {

        return ResponseHelper::success(
            new FinancialAccountResource(
                $this->service->update(
                $account,
                $request->validated()
            )),
            ResponseHelper::message('api.financial_account_update'),
            Response::HTTP_CREATED
        );
    }

    public function destroy(FinancialAccount $account)
    {
        return ResponseHelper::success(
            $this->service->delete($account),
            ResponseHelper::message('api.financial_account_destroy'),
            Response::HTTP_CREATED
        );
    }

    public function fullReport() {
        return ResponseHelper::success(
            new FullReportResource(
                $this->service->fullReport()
            ),
            ResponseHelper::message('api.full_report'),
            Response::HTTP_OK
        );
    }


}
