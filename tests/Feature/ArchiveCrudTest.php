<?php

declare(strict_types=1);

use App\Models\Archive;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;

test('archives support complete CRUD with distinct replacement and partial update semantics', function () {
    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);

    Schema::create('archive_v1', function (Blueprint $table): void {
        $table->id();

        foreach (Archive::ARCHIVE_ATTRIBUTES as $attribute) {
            $table->string($attribute, 400)->nullable();
        }
    });

    $url = '/api/v1/archives';
    $this->getJson($url)->assertUnauthorized();

    Sanctum::actingAs(new User(['user_type' => 'admin', 'status' => 1]));

    $this->postJson($url, [
        'attribute_1' => str_repeat('ع', 401),
        'attribute_2' => [],
        'attribute_3' => "before\0after",
    ])->assertUnprocessable()
        ->assertJsonStructure(['errors' => [
            'attribute_1' => ['ar', 'en'],
            'attribute_2' => ['ar', 'en'],
            'attribute_3' => ['ar', 'en'],
        ]]);

    $id = $this->postJson($url, [
        'id' => 999,
        'attribute_1' => str_repeat('ع', 400),
        'attribute_2' => 'Original',
    ])->assertCreated()
        ->assertJsonPath('data.id', 1)
        ->assertJsonPath('data.attribute_10', null)
        ->json('data.id');

    Archive::query()->insert(array_fill(0, 25, ['attribute_1' => 'Other record']));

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
