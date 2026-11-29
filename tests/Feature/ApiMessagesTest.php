<?php

declare(strict_types=1);

use App\Exceptions\BusinessValidationException;
use App\Models\User;
use App\Services\Inventory\ReportService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Lang;
use Laravel\Sanctum\Sanctum;

test('API translation catalogs match and referenced messages exist in both locales', function () {
    foreach (['api', 'business'] as $group) {
        $english = Lang::get($group, [], 'en');
        $arabic = Lang::get($group, [], 'ar');

        expect(array_keys($arabic))->toBe(array_keys($english));

        foreach ($english as $key => $message) {
            expect($message)->toMatch('/[a-z]/i');
            expect($arabic[$key])->toMatch('/\p{Arabic}/u');
        }
    }

    $files = [
        ...File::allFiles(app_path()),
        ...File::allFiles(base_path('routes')),
        new SplFileInfo(base_path('bootstrap/app.php')),
    ];

    foreach ($files as $file) {
        if ($file->getExtension() !== 'php') {
            continue;
        }

        foreach (token_get_all(File::get($file->getPathname())) as $token) {
            if (! is_array($token) || $token[0] !== T_CONSTANT_ENCAPSED_STRING) {
                continue;
            }

            $key = substr($token[1], 1, -1);

            if (preg_match('/^(api|business)\.[a-z][a-z_]*$/D', $key)) {
                expect(Lang::hasForLocale($key, 'ar'))->toBeTrue($key);
                expect(Lang::hasForLocale($key, 'en'))->toBeTrue($key);
            }
        }
    }
});

test('login and nested purchase validation return localized field details', function () {
    $this->postJson('/api/login')
        ->assertUnprocessable()
        ->assertJsonPath('errors.password.ar', 'الحقل كلمة المرور مطلوب.')
        ->assertJsonPath('errors.password.en', 'The password field is required.')
        ->assertJsonStructure(['message' => ['ar', 'en'], 'errors' => ['login' => ['ar', 'en']]]);

    Sanctum::actingAs(new User(['user_type' => 'admin', 'status' => 1]));

    $response = $this->postJson('/api/inventory/purchases', ['items' => [['quantity' => 0]]])
        ->assertUnprocessable();

    expect($response->json('errors')['items.0.quantity'])->toMatchArray([
        'ar' => 'يجب أن تكون قيمة كمية الصنف أكبر من 0.',
        'en' => 'The item quantity field must be greater than 0.',
    ]);
});

test('report responses retain their data and add a bilingual message', function () {
    Sanctum::actingAs(new User(['user_type' => 'admin', 'status' => 1]));

    $summary = [
        'total_revenues' => 100,
        'total_expenses' => 40,
        'total_received' => 80,
        'total_paid' => 40,
        'net_profit' => 60,
        'net_cash_flow' => 40,
    ];
    $this->mock(ReportService::class)->shouldReceive('financialSummary')->once()->andReturn($summary);

    $this->getJson('/api/inventory/reports/financial-summary')
        ->assertOk()
        ->assertJsonPath('data', $summary)
        ->assertJsonPath('message.ar', 'تم جلب الملخص المالي.')
        ->assertJsonPath('message.en', 'Financial summary retrieved.');
});

test('API preserves business errors and delegates unexpected errors to Laravel debug rendering', function () {
    config(['app.debug' => true]);
    Sanctum::actingAs(new User(['user_type' => 'admin', 'status' => 1]));

    $service = $this->mock(ReportService::class);
    $service->shouldReceive('cashFlow')->once()
        ->andThrow(BusinessValidationException::forField('quantity', 'business.allocation_exceeds_remaining', [
            'requested' => 12,
            'remaining' => 8,
        ]));
    $service->shouldReceive('cashFlow')->twice()->andThrow(new RuntimeException('Sensitive internal detail'));

    $this->getJson('/api/inventory/reports/cash-flow')
        ->assertUnprocessable()
        ->assertJsonPath('errors.quantity.ar', 'كمية التخصيص المطلوبة (12) تتجاوز الكمية المتبقية (8).')
        ->assertJsonPath('errors.quantity.en', 'The requested allocation quantity (12) exceeds the remaining quantity (8).');

    $this->getJson('/api/inventory/reports/cash-flow')
        ->assertInternalServerError()
        ->assertJsonPath('exception', RuntimeException::class)
        ->assertJsonPath('message', 'Sensitive internal detail');

    config(['app.debug' => false]);
    $this->getJson('/api/inventory/reports/cash-flow')
        ->assertInternalServerError()
        ->assertJsonPath('message', 'Server Error')
        ->assertJsonMissingPath('exception')
        ->assertDontSee('Sensitive internal detail');

    $this->getJson('/api/unknown-path')
        ->assertNotFound()
        ->assertJsonPath('message.ar', 'المورد المطلوب غير موجود.');

    $this->putJson('/api/login')
        ->assertStatus(405)
        ->assertHeader('Allow', 'POST')
        ->assertJsonPath('errors.code', 'METHOD_NOT_ALLOWED');
});
