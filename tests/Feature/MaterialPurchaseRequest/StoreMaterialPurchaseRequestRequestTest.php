<?php

use App\Http\Requests\MaterialPurchaseRequest\StoreMaterialPurchaseRequestRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;

uses(RefreshDatabase::class);

test('requester must reference an existing user', function () {
    $user = User::factory()->create(['department' => 'Operations']);
    $requesterRules = (new StoreMaterialPurchaseRequestRequest)->rules()['requester'];

    expect(Validator::make(['requester' => $user->id], ['requester' => $requesterRules])->passes())->toBeTrue()
        ->and(Validator::make(['requester' => $user->id + 1], ['requester' => $requesterRules])->fails())->toBeTrue();
});
