<?php

declare(strict_types=1);

use App\Models\Archive;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);

    Schema::create('archive_v1', function (Blueprint $table): void {
        $table->id();

        foreach (Archive::ARCHIVE_ATTRIBUTES as $attribute) {
            $table->string($attribute, 400)->nullable();
        }
    });

});

test('archives support batch creation with distinct replacement and partial update semantics', function () {
    $url = '/api/v1/archives';
    $this->getJson($url)->assertUnauthorized();

    Sanctum::actingAs(new User(['user_type' => 'admin', 'status' => 1]));

    $this->postJson($url, ['attribute_1' => 'Flat request'])->assertUnprocessable();
    $this->postJson($url, ['archives' => []])->assertUnprocessable();
    $this->postJson($url, ['archives' => array_fill(0, 101, ['attribute_1' => 'Record'])])
        ->assertUnprocessable();
    $this->postJson($url, ['archives' => [1 => ['attribute_1' => 'Record']]])
        ->assertUnprocessable();
    $this->postJson($url, ['archives' => [['id' => 999]]])->assertUnprocessable();

    $this->postJson($url, [
        'archives' => [
            ['attribute_1' => 'Valid record'],
            ['attribute_1' => str_repeat('ع', 401), 'attribute_2' => [], 'attribute_3' => "before\0after"],
        ],
    ])->assertUnprocessable()
        ->assertJsonStructure(['errors' => [
            'archives.1.attribute_1' => ['ar', 'en'],
            'archives.1.attribute_2' => ['ar', 'en'],
            'archives.1.attribute_3' => ['ar', 'en'],
        ]]);

    $this->assertDatabaseCount('archive_v1', 0);

    $id = $this->postJson($url, [
        'archives' => [
            ['attribute_1' => str_repeat('ع', 400), 'attribute_2' => 'Original'],
            ['attribute_1' => 'Second'],
            [],
        ],
    ])->assertCreated()
        ->assertJsonCount(3, 'data')
        ->assertJsonPath('data.0.id', 1)
        ->assertJsonPath('data.0.attribute_10', null)
        ->assertJsonPath('data.1.attribute_1', 'Second')
        ->assertJsonPath('data.2.attribute_1', null)
        ->json('data.0.id');

    Archive::query()->insert(array_fill(0, 23, ['attribute_1' => 'Other record']));

    $this->getJson($url)->assertOk()
        ->assertJsonCount(25, 'data.data')
        ->assertJsonPath('data.meta.total', 26);
    $this->getJson($url.'?page=2')->assertOk()->assertJsonPath('data.data.0.id', $id);
    $this->getJson($url.'/9223372036854775808')->assertNotFound();

    $recordUrl = $url.'/'.$id;
    $this->getJson($recordUrl)->assertOk()->assertJsonPath('data.attribute_2', 'Original');

    $this->patchJson($recordUrl, ['attribute_3' => 'Partial'])->assertOk()
        ->assertJsonPath('data.attribute_2', 'Original')
        ->assertJsonPath('data.attribute_3', 'Partial');

    $this->putJson($recordUrl, ['attribute_3' => 'Replacement'])->assertOk()
        ->assertJsonPath('data.attribute_2', null)
        ->assertJsonPath('data.attribute_3', 'Replacement');

    $this->deleteJson($recordUrl)->assertOk()->assertJsonPath('data.id', $id);
    $this->getJson($recordUrl)->assertNotFound();
});

test('archive batch rolls back when a later insert fails', function () {
    Sanctum::actingAs(new User(['user_type' => 'admin', 'status' => 1]));

    DB::unprepared(<<<'SQL'
        CREATE TRIGGER reject_archive_record BEFORE INSERT ON archive_v1
        WHEN NEW.attribute_1 = 'Reject'
        BEGIN
            SELECT RAISE(ABORT, 'Test insert failure');
        END;
        SQL);

    $this->postJson('/api/v1/archives', [
        'archives' => [
            ['attribute_1' => 'Valid record'],
            ['attribute_1' => 'Reject'],
        ],
    ])->assertInternalServerError();

    $this->assertDatabaseCount('archive_v1', 0);
});
