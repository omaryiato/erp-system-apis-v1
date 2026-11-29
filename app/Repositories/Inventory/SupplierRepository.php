<?php

namespace App\Repositories\Inventory;

use App\Models\Inventory\CashTransaction;
use App\Models\Inventory\Purchase;
use App\Models\Inventory\PurchaseItem;
use App\Models\Inventory\Supplier;
use Carbon\Carbon;

class SupplierRepository
{
    public function getAll()
    {
        return Supplier::with([
            'cashTransactions.financialAccount',
            'cashTransactions.cheque',
            'cashTransactions.purchase.supplier',
            'purchases.supplier',
            'purchases.items',
        ])->get();
    }

    public function getDetails(Supplier $supplier): ?Supplier
    {
        return $supplier->load([
            'cashTransactions.financialAccount',
            'cashTransactions.cheque',
            'cashTransactions.purchase.supplier',
            'purchases.supplier',
            'purchases.items',
        ]);
    }

    public function create(array $supplier_request): Supplier
    {
        return Supplier::create($supplier_request);
    }

    public function update(
        Supplier $supplier,
        array $supplier_request
    ): Supplier {
        $supplier->update($supplier_request);

        return $supplier->refresh();
    }

    public function delete(Supplier $supplier): bool
    {
        return (bool) $supplier->delete();
    }


    public function suppliersReport(
        ?string $from = null,
        ?string $to = null
    ): array {
        // $purchaseQuery = Purchase::query();
        $purchaseQuery = PurchaseItem::query()->whereHas('purchase', fn ($query) => $query->whereNotNull('supplier_id'));

        $cashQuery = CashTransaction::query();

        if ($from) {
            $fromDate = Carbon::createFromFormat('Y-m-d', $from);
            // $fromDate = Carbon::createFromFormat('Y-m-d', $from)
            //     ->startOfMonth();

            $purchaseQuery->whereHas('purchase', fn ($query) => $query->whereDate('purchase_date', '>=', $fromDate));

            $cashQuery->whereDate(
                'transaction_date',
                '>=',
                $fromDate
            );
        }

        if ($to) {
            $toDate = Carbon::createFromFormat('Y-m-d', $to);
            // $toDate = Carbon::createFromFormat('Y-m-d', $to)
            //     ->endOfMonth();

            $purchaseQuery->whereHas('purchase', fn ($query) => $query->whereDate('purchase_date', '<=', $toDate));

            $cashQuery->whereDate(
                'transaction_date',
                '<=',
                $toDate
            );
        }

        $totalPurchases = (float) $purchaseQuery
            ->sum('total_amount');

        $totalPaid = (float) $cashQuery
            ->where('transaction_type', 'purchase')
            ->whereIn('reference_id', Purchase::query()->whereNotNull('supplier_id')->select('id'))
            ->sum('amount');

        return [
            'total_purchases' => $totalPurchases,

            'total_paid' => $totalPaid,

            'outstanding' => max(
                $totalPurchases - $totalPaid,
                0
            ),
        ];
    }

    // public function suppliersReport(
    //     ?string $from = null,
    //     ?string $to = null ): array
    // {
    //     $supplier = Supplier::query();

    //     $purchasesQuery = $supplier->purchases()->items();

    //     $cashQuery = $supplier->cashTransactions();

    //     // if ($from) {
    //     //     $fromDate = Carbon::createFromFormat('Y-m-d', $from)->startOfMonth();

    //     //     $supplier->whereDate('revenue_date', '>=', $fromDate);
    //     // }

    //     // if ($to) {
    //     //     $toDate = Carbon::createFromFormat('Y-m-d', $to)->endOfMonth();

    //     //     $supplier->whereDate('revenue_date', '<=', $toDate);
    //     // }

    //     $totalPurchases = (float)
    //         $purchasesQuery->sum('total_amount');

    //     $totalPaid = (float) $cashQuery
    //         ->whereIn('transaction_type', [
    //             'supplier_payment',
    //             'expense',
    //         ])
    //         ->sum('amount');

    //     return [
    //         'supplier' => $supplier,

    //         'total_purchases' =>
    //             $totalPurchases,

    //         'total_paid' =>
    //             $totalPaid,

    //         'outstanding' =>
    //             max($totalPurchases - $totalPaid, 0),
    //     ];
    // }
}
