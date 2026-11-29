<?php

declare(strict_types=1);

use App\Models\User;
use App\Repositories\Inventory\ReportRepository;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;

test('party cash movements keep a running balance independently of other references', function () {
    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);

    Schema::create('parties_v1', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->boolean('is_active')->default(true);
        $table->integer('created_by')->nullable();
        $table->integer('updated_by')->nullable();
        $table->timestamps();
    });

    Schema::create('financial_accounts_v1', function (Blueprint $table): void {
        $table->id();
        $table->boolean('is_active')->default(true);
    });

    Schema::create('cash_transactions_v1', function (Blueprint $table): void {
        $table->id();
        $table->string('transaction_number')->unique();
        $table->string('transaction_type');
        $table->unsignedBigInteger('reference_id');
        $table->unsignedBigInteger('financial_account_id');
        $table->decimal('amount', 14, 2);
        $table->string('payment_method');
        $table->date('transaction_date');
        $table->integer('created_by')->nullable();
        $table->timestamps();
    });

    DB::table('financial_accounts_v1')->insert(['id' => 1]);
    Sanctum::actingAs((new User)->forceFill(['id' => 9, 'status' => 1, 'user_type' => 'admin']));

    $partyId = $this->postJson('/api/v1/parties', ['name' => 'Partner'])
        ->assertCreated()
        ->assertJsonPath('data.balance', '0.00')
        ->assertJsonPath('data.cash_transactions', [])
        ->json('data.id');

    $movement = [
        'reference_id' => $partyId,
        'financial_account_id' => 1,
        'payment_method' => 'cash',
        'transaction_date' => '2026-11-29',
    ];

    foreach ([['credit', 1000], ['debit', 200], ['credit', 1000], ['debit', 500]] as $index => [$type, $amount]) {
        $this->postJson('/api/inventory/cash-transactions', $movement + [
            'transaction_number' => 'PARTY-'.($index + 1),
            'transaction_type' => $type,
            'amount' => $amount,
        ])->assertCreated()
            ->assertJsonPath('data.party.id', $partyId)
            ->assertJsonMissingPath('data.party.cash_transactions');
    }

    expect(app(ReportRepository::class)->cashFlow([]))->toMatchArray([
        'total_income' => 2000.0,
        'total_expense' => 700.0,
        'net_cash_flow' => 1300.0,
    ]);
    $this->assertDatabaseCount('cash_transactions_v1', 4);
    $this->assertDatabaseHas('cash_transactions_v1', ['transaction_number' => 'PARTY-1', 'created_by' => 9]);

    DB::table('cash_transactions_v1')->insert($movement + [
        'transaction_number' => 'UNRELATED',
        'transaction_type' => 'revenue',
        'amount' => 250,
    ]);

    $this->getJson("/api/v1/parties/{$partyId}")
        ->assertOk()
        ->assertJsonPath('data.balance', '1300.00')
        ->assertJsonCount(4, 'data.cash_transactions')
        ->assertJsonPath('data.cash_transactions.0.transaction_type', 'debit')
        ->assertJsonPath('data.cash_transactions.1.transaction_type', 'credit')
        ->assertJsonPath('data.cash_transactions.0.party.id', $partyId);
    $this->patchJson("/api/v1/parties/{$partyId}", ['is_active' => false])
        ->assertOk()
        ->assertJsonPath('data.balance', '1300.00');
    $this->getJson('/api/v1/parties')->assertOk()
        ->assertJsonPath('data.0.is_active', false)
        ->assertJsonCount(4, 'data.0.cash_transactions');

    $this->postJson('/api/inventory/cash-transactions', $movement + [
        'transaction_number' => 'INACTIVE',
        'transaction_type' => 'debit',
        'amount' => 100,
    ])->assertUnprocessable();
    $this->assertDatabaseCount('cash_transactions_v1', 5);

    DB::table('cash_transactions_v1')->insert($movement + [
        'transaction_number' => 'FINAL-DEBIT',
        'transaction_type' => 'debit',
        'amount' => 1300,
    ]);
    $this->getJson("/api/v1/parties/{$partyId}")->assertJsonPath('data.balance', '0.00');
    $this->deleteJson("/api/v1/parties/{$partyId}")->assertConflict()
        ->assertJsonPath('errors.code', 'PARTY_HAS_CASH_TRANSACTIONS')
        ->assertJsonStructure(['message' => ['ar', 'en']]);
    $this->assertDatabaseHas('parties_v1', ['id' => $partyId]);

    $unusedId = $this->postJson('/api/v1/parties', ['name' => 'Unused'])->assertCreated()->json('data.id');
    DB::table('cash_transactions_v1')->insert(array_replace($movement, [
        'reference_id' => $unusedId,
        'transaction_number' => 'OTHER-REFERENCE',
        'transaction_type' => 'expense',
        'amount' => 100,
    ]));
    $this->deleteJson("/api/v1/parties/{$unusedId}")->assertOk();
    $this->getJson("/api/v1/parties/{$unusedId}")->assertNotFound();
    $this->assertDatabaseHas('cash_transactions_v1', ['transaction_number' => 'OTHER-REFERENCE']);
});
