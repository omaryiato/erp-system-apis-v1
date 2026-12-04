<?php

use App\Helpers\ResponseHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\UserController;
use App\Http\Controllers\Archive\ArchiveController;

use App\Http\Controllers\Attendance\EmployeeController;
use App\Http\Controllers\Attendance\AttendanceController;
use App\Http\Controllers\Attendance\EmployeeTransactionController;
use App\Http\Controllers\Attendance\EmployeePaymentController;
use App\Http\Controllers\Attendance\PayrollPeriodController;




use App\Http\Controllers\Inventory\CategoryController;
use App\Http\Controllers\Inventory\ItemController;
use App\Http\Controllers\Inventory\ProjectController;
use App\Http\Controllers\Inventory\SupplierController;
use App\Http\Controllers\Inventory\PurchaseController;



use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\Inventory\CashTransactionController;
use App\Http\Controllers\Inventory\ExpensesCategoryController;
use App\Http\Controllers\Inventory\ExpenseController;
use App\Http\Controllers\Inventory\RevenueController;
use App\Http\Controllers\Inventory\ReportsController;

use App\Http\Controllers\Asset\AssetCategoryController;
use App\Http\Controllers\Asset\AssetController;
use App\Http\Controllers\Asset\AssetMaintenanceController;
use App\Http\Controllers\Asset\AssetExpenseController;

use App\Http\Controllers\ChequeController;
use App\Http\Controllers\FinancialAccountController;
use App\Http\Controllers\PartyController;

use App\Http\Controllers\Document\DocumentCategoryController;
use App\Http\Controllers\Document\DocumentController;
use App\Http\Controllers\Invoices\InvoiceController;
use App\Http\Controllers\Invoices\InvoiceTemplateController;
use Illuminate\Support\Facades\DB;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:erp-login')->name('login');

Route::middleware([
    'auth:sanctum',
    'throttle:erp-api',
    'admin.access',
])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::prefix('v1')->group(function () {
        Route::apiResource('parties', PartyController::class)
            ->where(['party' => '[1-9][0-9]{0,18}']);

        Route::apiResource('archives', ArchiveController::class)
            ->where(['archive' => '[1-9][0-9]{0,18}']);




    });

    Route::get('/refresh', [AuthController::class, 'refresh']);

    Route::prefix('hr')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Employees
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'employees',
            EmployeeController::class
        );


        /*
        |--------------------------------------------------------------------------
        | Attendance
        |--------------------------------------------------------------------------
        */

        Route::get(
            'attendance/history',
            [AttendanceController::class, 'attendanceHistory']
        );

        Route::get(
            'attendance/history/{attendance}',
            [AttendanceController::class, 'attendanceHistoryDetails']
        );

        Route::get(
            'employees/{employee}/history/attendance',
            [AttendanceController::class, 'employeeHistoryAttendance']
        );

        Route::get(
            'attendance',
            [AttendanceController::class, 'index']
        );

        Route::post(
            'attendance',
            [AttendanceController::class, 'store']
        );


        Route::get(
            'attendance/{attendance}',
            [AttendanceController::class, 'show']
        );

        Route::put(
            'attendance/{attendance}',
            [AttendanceController::class, 'update']
        );

        Route::get(
            'employees/{employee}/attendance',
            [AttendanceController::class, 'employeeAttendance']
        );

        Route::delete(
            'attendance/{attendance}',
            [AttendanceController::class, 'destroy']
        );




        /*
        |--------------------------------------------------------------------------
        | Transactions
        |--------------------------------------------------------------------------
        */

        Route::get(
            'transactions',
            [EmployeeTransactionController::class, 'index']
        );

        Route::post(
            'transactions',
            [EmployeeTransactionController::class, 'store']
        );

        Route::get(
            'transactions/{transaction}',
            [EmployeeTransactionController::class, 'show']
        );

        Route::put(
            'transactions/{transaction}',
            [EmployeeTransactionController::class, 'update']
        );

        Route::delete(
            'transactions/{transaction}',
            [EmployeeTransactionController::class, 'destroy']
        );

        Route::get(
            'employees/{employee}/transactions',
            [
                EmployeeTransactionController::class,
                'employeeTransactions'
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Payments
        |--------------------------------------------------------------------------
        */

        Route::get(
            'payments',
            [EmployeePaymentController::class, 'index']
        );

        Route::post(
            'payments',
            [EmployeePaymentController::class, 'store']
        );

        Route::get(
            'payments/{payment}',
            [EmployeePaymentController::class, 'show']
        );

        Route::put(
            'payments/{payment}',
            [EmployeePaymentController::class, 'update']
        );

        Route::delete(
            'payments/{payment}',
            [EmployeePaymentController::class, 'destroy']
        );

        Route::get(
            'employees/{employee}/payments',
            [
                EmployeePaymentController::class,
                'employeePayments'
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Payroll Periods
        |--------------------------------------------------------------------------
        */

        Route::get(
            'payroll-periods',
            [PayrollPeriodController::class, 'index']
        );

        Route::post(
            'payroll-periods',
            [PayrollPeriodController::class, 'store']
        );

        Route::get(
            'payroll-periods/{period}',
            [PayrollPeriodController::class, 'show']
        );

        Route::post(
            'payroll-periods/{period}/close',
            [PayrollPeriodController::class, 'close']
        );

        Route::get(
            'payroll-periods/{period}/report',
            [PayrollPeriodController::class, 'report']
        );

        Route::delete(
            'payroll-periods/{period}',
            [PayrollPeriodController::class, 'destroy']
        );




    });


    Route::prefix('inventory')->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Categories
            |--------------------------------------------------------------------------
            */

            Route::apiResource(
                'categories',
                CategoryController::class
            );


            /*
            |--------------------------------------------------------------------------
            | Items
            |--------------------------------------------------------------------------
            */

            Route::apiResource(
                'items',
                ItemController::class
            );

            Route::get(
                'items/{id}/snapshots',
                [ItemController::class, 'snapshots']
            );


            /*
            |--------------------------------------------------------------------------
            | Projects
            |--------------------------------------------------------------------------
            */

            Route::apiResource(
                'projects',
                ProjectController::class
            );

            Route::get(
                'projects-report',
                [ProjectController::class, 'projectsReport']
            );


            /*
            |--------------------------------------------------------------------------
            | Suppliers
            |--------------------------------------------------------------------------
            */

            Route::apiResource(
                'suppliers',
                SupplierController::class
            );

            Route::get(
                'suppliers-report',
                [SupplierController::class, 'suppliersReport']
            );

            /*
            |--------------------------------------------------------------------------
            | Purchases
            |--------------------------------------------------------------------------
            */


            Route::apiResource(
                'purchases',
                PurchaseController::class
            );

            Route::get(
                'purchases-report',
                [PurchaseController::class, 'purchasesReport']
            );

            /*
            |--------------------------------------------------------------------------
            | Expenses Category
            |--------------------------------------------------------------------------
            */

            Route::apiResource(
                'expenses-category',
                ExpensesCategoryController::class
            );

            /*
            |--------------------------------------------------------------------------
            | Expenses
            |--------------------------------------------------------------------------
            */

            Route::apiResource(
                'expenses',
                ExpenseController::class
            )->middlewareFor(['store', 'update'], ['auth:sanctum', 'admin.access']);

            Route::get(
                'expenses-report',
                [ExpenseController::class, 'expensesReport']
            );

            /*
            |--------------------------------------------------------------------------
            | Revenues
            |--------------------------------------------------------------------------
            */

            Route::apiResource(
                'revenues',
                RevenueController::class
            )->middlewareFor(['store', 'update'], ['auth:sanctum', 'admin.access']);

            Route::get(
                'revenues-report',
                [RevenueController::class, 'revenuesReport']
            );

            /*
            |--------------------------------------------------------------------------
            | Cash Transaction
            |--------------------------------------------------------------------------
            */

            Route::get(
                'cash-transactions',
                [CashTransactionController::class, 'index']
            );

            Route::post(
                'cash-transactions',
                [CashTransactionController::class, 'store']
            )->middleware(['auth:sanctum', 'admin.access']);

            Route::post(
                'cash-transactions/{cashTransaction}',
                [CashTransactionController::class, 'update']
            )->middleware(['auth:sanctum', 'admin.access']);

            /*
            |--------------------------------------------------------------------------
            | Reports
            |--------------------------------------------------------------------------
            */

            Route::prefix('reports')
                ->controller(ReportsController::class)
                ->group(function () {

                    Route::get(
                        'operation-report',
                        'operationReport'
                    );

                    Route::get(
                        'financial-summary',
                        'financialSummary'
                    );

                    Route::get(
                        'cash-flow',
                        'cashFlow'
                    );


                    Route::get(
                        'outstanding-expenses',
                        'outstandingExpenses'
                    );

                    Route::get(
                        'outstanding-revenues',
                        'outstandingRevenues'
                    );

                    Route::get(
                        'cash-transactions',
                        'cashTransactions'
                    );

                    Route::get(
                        'monthly-financial',
                        'monthlyFinancial'
                    );
                });

            Route::get('truncate', function () {

                // DB::statement('TRUNCATE TABLE
                //     categories_v1,
                //     items_v1,
                //     item_snapshots_v1,
                //     projects_v1,
                //     suppliers_v1,
                //     purchases_v1,
                //     purchase_items_v1,
                //     purchase_allocations_v1,
                //     expenses_v1,
                //     revenues_v1,
                //     cash_transactions_v1
                //     RESTART IDENTITY CASCADE
                // ');

                return response()->json([
                    'success' => true,
                    'message' => ResponseHelper::message('api.inventory_truncate_noop'),
                ]);
            });
    });


    Route::prefix('asset')->group(function () {


        /*
        |--------------------------------------------------------------------------
        | Asset Categories
        |--------------------------------------------------------------------------
        */

            Route::apiResource('category', AssetCategoryController::class);

        /*
        |--------------------------------------------------------------------------
        | Assets
        |--------------------------------------------------------------------------
        */

            Route::apiResource('asset', AssetController::class);
            Route::get('assets-report', [AssetController::class, 'assetsReport']);

        /*
        |--------------------------------------------------------------------------
        | Asset Maintenance
        |--------------------------------------------------------------------------
        */

            Route::apiResource('maintenance', AssetMaintenanceController::class);

        /*
        |--------------------------------------------------------------------------
        | Asset Expenses
        |--------------------------------------------------------------------------
        */

            Route::apiResource('asset-expenses', AssetExpenseController::class);


            Route::get('truncate', function () {

                DB::statement('TRUNCATE TABLE
                    asset_categories_v1,
                    assets_v1,
                    asset_maintenance_v1,
                    asset_expenses_v1
                    RESTART IDENTITY CASCADE
                ');

                return response()->json([
                    'success' => true,
                    'message' => ResponseHelper::message('api.asset_tables_cleared'),
                ]);
            });


    });


    Route::prefix('financial')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Financial Accounts
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'accounts',
            FinancialAccountController::class
        );

        Route::get(
            'full-report',
            [FinancialAccountController::class, 'fullReport']
        );


        /*
        |--------------------------------------------------------------------------
        | Cheques
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'cheques',
            ChequeController::class
        );

    });


    Route::prefix('documents')->group(function () {

        Route::prefix('/invoice-templates')->name('invoice-templates.')->group(function () {
            Route::get('/', [InvoiceTemplateController::class, 'index'])->name('index');
            Route::post('/', [InvoiceTemplateController::class, 'store'])->name('store');

            Route::prefix('{invoiceTemplate}')->where(['invoiceTemplate' => '[1-9][0-9]{0,18}'])->group(function () {
                Route::get('/', [InvoiceTemplateController::class, 'show'])->name('show');
                Route::patch('/', [InvoiceTemplateController::class, 'update'])->name('update');
                Route::delete('/', [InvoiceTemplateController::class, 'destroy'])->name('destroy');
            });
        });

        Route::prefix('/invoices')->name('invoices.')->group(function () {
            Route::get('/', [InvoiceController::class, 'index'])->name('index');
            Route::post('/', [InvoiceController::class, 'store'])->name('store');

            Route::prefix('{invoice}')->where(['invoice' => '[1-9][0-9]{0,18}'])->group(function () {
                Route::get('/', [InvoiceController::class, 'show'])->name('show');
                Route::patch('/', [InvoiceController::class, 'update'])->name('update');
                Route::delete('/', [InvoiceController::class, 'destroy'])->name('destroy');
                Route::post('issue', [InvoiceController::class, 'issue'])->name('issue');
            });
        });

        /*
        |--------------------------------------------------------------------------
        | Document Categories
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'document-categories',
            DocumentCategoryController::class
        );


        /*
        |--------------------------------------------------------------------------
        | Documents
        |--------------------------------------------------------------------------
        */

        Route::apiResource(
            'documents',
            DocumentController::class
        )->middlewareFor(['store', 'update', 'destroy'], ['auth:sanctum', 'admin.access']);


        /*
        |--------------------------------------------------------------------------
        | Document Versions
        |--------------------------------------------------------------------------
        */

        // Route::post(
        //     '{id}/versions',
        //     [DocumentController::class, 'uploadVersion']
        // );

        // Route::get(
        //     '{id}/versions',
        //     [DocumentController::class, 'versions']
        // );

        Route::get(
            'get/{document}/version/{documentVersion}',
            [DocumentController::class, 'getDocumentVersion']
        )->name('get.document.version');
    });

    /***************************************** Users *******************************************/

    Route::apiResource('user', UserController::class)
        ->middlewareFor(['store', 'update'], ['auth:sanctum', 'admin.access']);



});
