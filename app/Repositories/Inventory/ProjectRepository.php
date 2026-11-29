<?php

namespace App\Repositories\Inventory;

use App\Models\Inventory\CashTransaction;
use App\Models\Inventory\Project;
use App\Models\Inventory\Revenue;
use Carbon\Carbon;

class ProjectRepository
{
    public function getAll()
    {
        return Project::with([
            'revenues',
            'cashTransactions.financialAccount',
            'cashTransactions.cheque',
            'cashTransactions.revenue.project',
            ])->get();
    }

    public function getDetails(Project $project): ?Project
    {
        return $project->load([
            'revenues',
            'cashTransactions.financialAccount',
            'cashTransactions.cheque',
            'cashTransactions.revenue.project',
            ]);
    }

    public function create(array $project_request): Project
    {
        return Project::create($project_request);
    }

    public function update(
        Project $project,
        array $project_request
    ): Project {
        $project->update($project_request);

        return $project->refresh();
    }

    public function delete(Project $project): bool
    {
        return (bool) $project->delete();
    }

    public function projectsReport(
        ?string $from = null,
        ?string $to = null
    ): array {
        $revenueQuery = Revenue::query()->whereNotNull('project_id');

        $cashQuery = CashTransaction::query()
            ->whereIn('reference_id', Revenue::query()->whereNotNull('project_id')->select('id'));

        if ($from) {
            $fromDate = Carbon::createFromFormat('Y-m-d', $from);
            // $fromDate = Carbon::createFromFormat('Y-m-d', $from)
            //     ->startOfMonth();

            $revenueQuery->whereDate('revenue_date', '>=', $fromDate);

            $cashQuery->whereDate('transaction_date', '>=', $fromDate);
        }

        if ($to) {
            $toDate = Carbon::createFromFormat('Y-m-d', $to);
            
            // $toDate = Carbon::createFromFormat('Y-m-d', $to)
            //     ->endOfMonth();

            $revenueQuery->whereDate('revenue_date', '<=', $toDate);

            $cashQuery->whereDate('transaction_date', '<=', $toDate);
        }

        $totalRevenue = (float) $revenueQuery->sum('amount');

        $received = (float) $cashQuery
            ->whereIn('transaction_type', [
                // 'income',
                // 'other_income',
                // 'revenue_payment',
                'revenue',
            ])
            ->sum('amount');

        return [
            'total_revenue' => $totalRevenue,

            'received' => $received,

            'receivable' => max(
                $totalRevenue - $received,
                0
            ),
        ];
    }

    // public function projectsReport(
    //     ?string $from = null,
    //     ?string $to = null ): array
    // {
    //     $project = Project::query();

    //     $revenueQuery = $project
    //         ->revenues();

    //     $cashQuery = $project
    //         ->cashTransactions();

    //     // if ($from) {
    //     //     $fromDate = Carbon::createFromFormat('Y-m-d', $from)->startOfMonth();

    //     //     $project->whereDate('revenue_date', '>=', $fromDate);
    //     // }

    //     // if ($to) {
    //     //     $toDate = Carbon::createFromFormat('Y-m-d', $to)->endOfMonth();

    //     //     $project->whereDate('revenue_date', '<=', $toDate);
    //     // }


    //     $totalRevenues = (float)
    //         $revenueQuery->sum('amount');

    //     // $paid = (float) $cashQuery
    //     //     ->clone()
    //     //     ->sum('amount');

    //     $received = (float) $cashQuery
    //         ->clone()
    //         ->whereIn('transaction_type', [
    //             'income',
    //             'other_income',
    //             'revenue_payment',
    //         ])
    //         ->sum('amount');

    //     return [
    //         'project' => $project,

    //         'total_revenue' =>
    //             $totalRevenues,

    //         'received' =>
    //             $received,


    //         'receivable' =>
    //             max($totalRevenues - $received, 0),

    //     ];
    // }
}
