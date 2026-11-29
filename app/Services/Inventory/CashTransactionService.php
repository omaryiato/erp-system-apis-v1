<?php

namespace App\Services\Inventory;

use App\Exceptions\BusinessValidationException;
use App\Models\Inventory\CashTransaction;
use App\Repositories\Inventory\CashTransactionRepository;
use Illuminate\Support\Facades\DB;
use App\Services\ChequeService;
use App\Services\PartyService;


class CashTransactionService
{
    public function __construct(
        private CashTransactionRepository $repository,
        protected ChequeService $chequeService,
        private PartyService $partyService,
    ) {}

    public function getAll()
    {
        return  $this->repository->getAll();
    }


    public function create(array $data, int $actorId): CashTransaction
    {
        return DB::transaction(function () use ($data, $actorId) {
            if (in_array($data['transaction_type'], CashTransaction::PARTY_TYPES, true)) {
                $this->partyService->ensureActiveForTransaction((int) $data['reference_id']);
                $data['created_by'] = $actorId;
                unset($data['updated_by']);

                return $this->repository->create($data);
            }

            if (isset($data['payment_method']) &&
                $data['payment_method'] == 'cheques') {

                if (!isset($data['cheque_id']) ) {


                    if (! isset($data['cheque'])) {
                        throw BusinessValidationException::forField('payment_method', 'business.cheque_details_required');
                    }

                    $cheque_info = $this->chequeService->create(
                        $data['cheque']
                    );

                    $data['cheques_id'] = $cheque_info->id;
                    $data['cheque_amount'] = $cheque_info->amount;


                } else {
                    $data['cheques_id'] = $data['cheque_id'];
                    $data['cheque_amount'] = $data['amount'];
                }



            }

            $this->validatePayment($data);

            // $data['transaction_number'] =
            //     $this->generateTransactionNumber();

            $data['created_by'] = $actorId;
            unset($data['updated_by']);

            return $this->repository->create($data);
        });
    }

    public function update(CashTransaction $transaction, array $data, int $actorId): CashTransaction
    {
        return DB::transaction(function () use ($transaction, $data, $actorId): CashTransaction {
            $transaction = $this->repository->lockById($transaction->id);

            if ($transaction->employee_payment_id !== null
                || ! in_array($transaction->transaction_type, ['expense', 'revenue', 'purchase'], true)
                || in_array($data['transaction_type'], CashTransaction::PARTY_TYPES, true)) {
                throw BusinessValidationException::forField('transaction_type', 'business.transaction_cannot_be_edited');
            }

            if ($data['payment_method'] !== $transaction->payment_method
                && in_array('cheques', [$data['payment_method'], $transaction->payment_method], true)) {
                throw BusinessValidationException::forField('payment_method', 'business.cheque_method_cannot_be_changed');
            }

            $this->validatePayment($data, $transaction->id);
            $data['updated_by'] = $actorId;

            return $this->repository->update($transaction, $data);
        });
    }

    private function validatePayment(array $data, ?int $exceptId = null): void
    {
        $type = $data['transaction_type'];
        $referenceId = (int) $data['reference_id'];
        $expected = $this->repository->lockReferenceAmount($type, $referenceId);
        $paid = $this->repository->sumForReference($type, $referenceId, $exceptId);
        $remaining = round((float) $expected - (float) $paid, 2);

        if ((float) $data['amount'] > $remaining) {
            throw BusinessValidationException::forField('amount', 'business.payment_exceeds_remaining');
        }
    }

    private function generateTransactionNumber(): string
    {
        $last = CashTransaction::query()
            ->latest('id')
            ->value('id');

        return 'TRX-' .
            str_pad(
                ($last ?? 0) + 1,
                6,
                '0',
                STR_PAD_LEFT
            );
    }
}
