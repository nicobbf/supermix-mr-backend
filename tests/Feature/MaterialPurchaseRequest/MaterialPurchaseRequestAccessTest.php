<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('warehouse users can create an MR for a requester in another department', function () {
    $warehouseUser = User::factory()->create(['department' => 'warehouse']);
    $requester = User::factory()->create(['department' => 'operations']);
    Storage::fake('public');

    $response = $this->actingAs($warehouseUser)
        ->post('/api/mr', [
            'number' => 'MR-001',
            'requester' => $requester->id,
            'quantity' => 3,
            'unit' => 'pieces',
            'description' => 'Replacement parts',
            'remarks' => 'Needed before the scheduled maintenance.',
            'image' => UploadedFile::fake()->image('replacement-parts.png'),
        ], ['Accept' => 'application/json'])
        ->assertCreated();

    $imagePath = $response->json('image');

    expect($imagePath)->toBeString()
        ->and(Storage::disk('public')->exists($imagePath))->toBeTrue();

    $response->assertJsonPath('requester', $requester->id);
    $response->assertJsonPath('remarks', 'Needed before the scheduled maintenance.');

    $this->getJson("/api/mr/{$response->json('id')}")
        ->assertSuccessful()
        ->assertJsonPath('remarks', 'Needed before the scheduled maintenance.');

    $this->assertDatabaseHas('material_purchase_request', [
        'number' => 'MR-001',
        'requester' => $requester->id,
        'image' => $imagePath,
        'remarks' => 'Needed before the scheduled maintenance.',
    ]);
});

test('creating an MR requires an uploaded image', function () {
    $warehouseUser = User::factory()->create(['department' => 'warehouse']);
    $requester = User::factory()->create(['department' => 'operations']);

    $this->actingAs($warehouseUser)
        ->postJson('/api/mr', [
            'number' => 'MR-006',
            'requester' => $requester->id,
            'quantity' => 3,
            'unit' => 'pieces',
            'description' => 'Replacement parts',
            'image' => 'requests/replacement-parts.png',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('image');

    $this->assertDatabaseCount('material_purchase_request', 0);
});

test('creating an MR rejects images larger than 10 MB', function () {
    $warehouseUser = User::factory()->create(['department' => 'warehouse']);
    $requester = User::factory()->create(['department' => 'operations']);

    $this->actingAs($warehouseUser)
        ->post('/api/mr', [
            'number' => 'MR-007',
            'requester' => $requester->id,
            'quantity' => 3,
            'unit' => 'pieces',
            'description' => 'Replacement parts',
            'image' => UploadedFile::fake()->image('large.png')->size(10241),
        ], ['Accept' => 'application/json'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('image');

    $this->assertDatabaseCount('material_purchase_request', 0);
});

test('users outside warehouse cannot create an MR', function () {
    $user = User::factory()->create(['department' => 'operations']);

    $this->actingAs($user)
        ->postJson('/api/mr', [
            'number' => 'MR-002',
            'requester' => $user->id,
            'quantity' => 2,
            'unit' => 'pieces',
            'description' => 'Replacement parts',
            'image' => 'requests/replacement-parts.png',
        ])
        ->assertForbidden();

    $this->assertDatabaseCount('material_purchase_request', 0);
});

test('users can view only MRs requested by users in their department', function () {
    $operationsUser = User::factory()->create(['department' => 'operations']);
    $otherDepartmentUser = User::factory()->create(['department' => 'finance']);

    $createMr = function (User $requester, string $number): int {
        return DB::table('material_purchase_request')->insertGetId([
            'number' => $number,
            'requester' => $requester->id,
            'quantity' => 1,
            'unit' => 'pieces',
            'description' => 'Test request',
            'image' => 'requests/test.png',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    };

    $operationsMrId = $createMr($operationsUser, 'MR-003');
    $financeMrId = $createMr($otherDepartmentUser, 'MR-004');

    $this->actingAs($operationsUser)
        ->getJson('/api/mr')
        ->assertSuccessful()
        ->assertJsonCount(1)
        ->assertJsonFragment(['id' => $operationsMrId])
        ->assertJsonMissing(['id' => $financeMrId]);

    $this->getJson("/api/mr/{$operationsMrId}")->assertSuccessful();
    $this->getJson("/api/mr/{$financeMrId}")->assertNotFound();

    $warehouseUser = User::factory()->create(['department' => 'warehouse']);

    $this->actingAs($warehouseUser)
        ->getJson('/api/mr')
        ->assertSuccessful()
        ->assertJsonCount(2);
});

test('users outside warehouse cannot update or delete MRs', function () {
    $user = User::factory()->create(['department' => 'operations']);
    $mrId = DB::table('material_purchase_request')->insertGetId([
        'number' => 'MR-005',
        'requester' => $user->id,
        'quantity' => 1,
        'unit' => 'pieces',
        'description' => 'Test request',
        'image' => 'requests/test.png',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($user)
        ->putJson("/api/mr/{$mrId}", ['description' => 'Changed request'])
        ->assertForbidden();

    $this->deleteJson("/api/mr/{$mrId}")->assertMethodNotAllowed();
});

test('warehouse users can partially update an MR without clearing its image', function () {
    $warehouseUser = User::factory()->create(['department' => 'warehouse']);
    $requester = User::factory()->create(['department' => 'operations']);
    $mrId = DB::table('material_purchase_request')->insertGetId([
        'number' => 'MR-008',
        'requester' => $requester->id,
        'quantity' => 3,
        'unit' => 'pieces',
        'description' => 'Replacement parts',
        'status' => 'processing',
        'image' => 'material-purchase-requests/existing.png',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->actingAs($warehouseUser)
        ->patchJson("/api/mr/{$mrId}", ['description' => 'Updated replacement parts'])
        ->assertSuccessful()
        ->assertJsonPath('description', 'Updated replacement parts')
        ->assertJsonPath('image', 'material-purchase-requests/existing.png')
        ->assertJsonPath('number', 'MR-008');

    $this->assertDatabaseHas('material_purchase_request', [
        'id' => $mrId,
        'description' => 'Updated replacement parts',
        'image' => 'material-purchase-requests/existing.png',
    ]);
});

test('warehouse users can replace an MR image', function () {
    $warehouseUser = User::factory()->create(['department' => 'warehouse']);
    $requester = User::factory()->create(['department' => 'operations']);
    $mrId = DB::table('material_purchase_request')->insertGetId([
        'number' => 'MR-009',
        'requester' => $requester->id,
        'quantity' => 1,
        'unit' => 'pieces',
        'description' => 'Replacement parts',
        'image' => 'material-purchase-requests/existing.png',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    Storage::fake('public');

    $response = $this->actingAs($warehouseUser)
        ->patch('/api/mr/'.$mrId, [
            'image' => UploadedFile::fake()->image('replacement.png'),
        ], ['Accept' => 'application/json'])
        ->assertSuccessful();

    $imagePath = $response->json('image');

    expect($imagePath)->toBeString()
        ->and(Storage::disk('public')->exists($imagePath))->toBeTrue();

    $this->assertDatabaseHas('material_purchase_request', [
        'id' => $mrId,
        'image' => $imagePath,
    ]);
});
