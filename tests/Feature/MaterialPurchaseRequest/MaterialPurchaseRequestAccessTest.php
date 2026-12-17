<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('warehouse users can create an MR for a requester in another department', function () {
    $warehouseUser = User::factory()->create(['department' => 'warehouse']);
    $requester = User::factory()->create(['department' => 'operations']);

    $this->actingAs($warehouseUser)
        ->postJson('/api/mr', [
            'number' => 'MR-001',
            'requester' => $requester->id,
            'quantity' => 3,
            'unit' => 'pieces',
            'description' => 'Replacement parts',
            'image' => 'requests/replacement-parts.png',
        ])
        ->assertCreated()
        ->assertJsonPath('requester', $requester->id);

    $this->assertDatabaseHas('material_purchase_request', [
        'number' => 'MR-001',
        'requester' => $requester->id,
    ]);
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
        ->assertMethodNotAllowed();

    $this->deleteJson("/api/mr/{$mrId}")->assertMethodNotAllowed();
});
