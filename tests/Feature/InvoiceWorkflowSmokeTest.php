<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
    DB::unprepared(<<<'SQL'
        CREATE TABLE invoice_templates_v1 (
            id INTEGER PRIMARY KEY, name TEXT NOT NULL, language TEXT DEFAULT 'ar',
            is_active BOOLEAN DEFAULT TRUE, header_config TEXT DEFAULT '{}', footer_config TEXT DEFAULT '{}',
            sections_config TEXT DEFAULT '[]', created_at TEXT, updated_at TEXT
        );
        CREATE TABLE invoices_v1 (
            id INTEGER PRIMARY KEY, invoice_number TEXT UNIQUE, status TEXT DEFAULT 'DRAFT',
            issue_date TEXT, due_date TEXT, issued_at TEXT, bill_to_name TEXT, bill_to_address TEXT,
            issuer_snapshot TEXT, template_snapshot TEXT, title TEXT, description TEXT, notes TEXT,
            currency_code TEXT NOT NULL, subtotal TEXT, discount_total TEXT, tax_total TEXT, grand_total TEXT,
            created_by INTEGER, updated_by INTEGER, created_at TEXT, updated_at TEXT
        );
        CREATE TABLE invoice_items_v1 (
            id INTEGER PRIMARY KEY, invoice_id INTEGER NOT NULL REFERENCES invoices_v1(id) ON DELETE RESTRICT,
            line_number INTEGER NOT NULL, description TEXT NOT NULL, quantity TEXT, unit_price TEXT,
            discount_amount TEXT, tax_rate TEXT, tax_amount TEXT, line_total TEXT,
            UNIQUE (invoice_id, line_number)
        );
    SQL);
});

test('invoice and template lifecycle through the protected HTTP routes', function () {
    $invoices = route('invoices.index', absolute: false);
    $templates = route('invoice-templates.index', absolute: false);
    $this->getJson($invoices)->assertUnauthorized();
    Sanctum::actingAs((new User)->forceFill(['id' => 7, 'user_type' => 'employee', 'status' => 1]));
    $this->getJson($invoices)->assertForbidden();
    Sanctum::actingAs((new User)->forceFill(['id' => 7, 'user_type' => 'admin', 'status' => 1]));

    $this->postJson($templates, ['name' => 'Bad', 'header_config' => ['list']])
        ->assertUnprocessable()->assertJsonStructure(['errors' => ['header_config' => ['ar', 'en']]]);
    $this->postJson($templates, ['name' => 'Bad', 'header_config' => ['nested' => ['title' => "a\0b"]]])
        ->assertUnprocessable();
    $template = $this->postJson($templates, ['name' => 'Original', 'sections_config' => ['items']])
        ->assertCreated()->json('data.id');
    $this->getJson("$templates/$template")->assertOk()->assertJsonPath('data.name', 'Original');
    $this->getJson($templates)->assertOk()->assertJsonCount(1, 'data');

    $this->postJson($invoices, [])->assertUnprocessable();
    $this->postJson($invoices, ['currency_code' => 'JOD', 'items' => [['description' => 'Bad', 'quantity' => 1, 'unit_price' => 1, 'tax_amount' => 1]]])
        ->assertUnprocessable();
    $this->postJson($invoices, ['currency_code' => 'JOD', 'title' => "a\0b"])->assertUnprocessable();

    $id = $this->postJson($invoices, [
        'currency_code' => 'JOD', 'bill_to_name' => 'Customer', 'issue_date' => '2026-12-04',
        'invoice_number' => 'client-number', 'grand_total' => '999.99',
        'items' => [
            ['description' => 'Labor', 'quantity' => '1.005', 'unit_price' => '1.00', 'discount_amount' => '0.01', 'tax_rate' => 50],
            ['description' => 'Extra', 'quantity' => 2, 'unit_price' => 10],
        ],
    ])->assertCreated()->assertJsonPath('data.invoice_number', null)
        ->assertJsonPath('data.grand_total', '21.50')
        ->assertJsonPath('data.items.0.tax_amount', '0.50')
        ->assertJsonPath('data.items.1.line_number', 2)
        ->json('data.id');

    $this->assertDatabaseHas('invoices_v1', ['id' => $id, 'created_by' => 7]);
    $this->getJson($invoices)->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $id)
        ->assertJsonMissingPath('data.0.items')
        ->assertJsonMissingPath('data.pagination');
    $this->patchJson("$invoices/$id", ['title' => 'Draft'])->assertOk()->assertJsonCount(2, 'data.items');
    $this->patchJson("$invoices/$id", ['due_date' => '2026-12-03'])
        ->assertUnprocessable()->assertJsonStructure(['errors' => ['due_date' => ['ar', 'en']]]);
    $this->patchJson("$invoices/$id", ['items' => [['description' => 'Bad', 'quantity' => 1, 'unit_price' => 1, 'discount_amount' => 2]]])
        ->assertUnprocessable();
    $this->getJson("$invoices/$id")->assertOk()->assertJsonCount(2, 'data.items');
    $this->patchJson("$invoices/$id", ['items' => [['description' => 'Final', 'quantity' => 1, 'unit_price' => 12.35, 'tax_rate' => 10]]])
        ->assertOk()->assertJsonCount(1, 'data.items')->assertJsonPath('data.grand_total', '13.59');

    $issue = ['invoice_template_id' => $template, 'issuer_snapshot' => ['name' => 'Issuer']];
    $this->patchJson("$templates/$template", ['is_active' => false])->assertOk();
    $this->postJson("$invoices/$id/issue", $issue)->assertUnprocessable();
    $this->patchJson("$templates/$template", ['is_active' => true])->assertOk();
    $this->postJson("$invoices/$id/issue", $issue)->assertOk()
        ->assertJsonPath('data.invoice_number', "INV-$id")
        ->assertJsonPath('data.status', 'ISSUED')
        ->assertJsonPath('data.template_snapshot.name', 'Original')
        ->assertJsonPath('data.issuer_snapshot.name', 'Issuer');

    $this->patchJson("$templates/$template", ['name' => 'Revised'])->assertOk();
    $this->deleteJson("$templates/$template")->assertOk();
    $this->getJson("$invoices/$id")->assertOk()->assertJsonPath('data.template_snapshot.name', 'Original');
    $this->postJson("$invoices/$id/issue", $issue)->assertConflict();
    $this->patchJson("$invoices/$id", ['title' => 'Blocked'])->assertConflict();
    $this->deleteJson("$invoices/$id")->assertConflict();

    $draft = $this->postJson($invoices, ['currency_code' => 'JOD', 'items' => [
        ['description' => 'Remove', 'quantity' => 1, 'unit_price' => 1],
    ]])->assertCreated()->json('data.id');
    $this->deleteJson("$invoices/$draft")->assertOk();
    $this->assertDatabaseMissing('invoice_items_v1', ['invoice_id' => $draft]);
    $this->getJson("$invoices/$draft")->assertNotFound();
    $this->getJson("$invoices/9223372036854775808")->assertNotFound();
    $this->getJson("$templates/9223372036854775808")->assertNotFound();
});
