<?php

namespace App\Http\Controllers\Api;

use App\Helpers\MaterialPurchaseRequestImageStorage;
use App\Http\Controllers\Controller;
use App\Http\Requests\MaterialPurchaseRequest\StoreMaterialPurchaseRequestRequest;
use App\Http\Requests\MaterialPurchaseRequest\UpdateMaterialPurchaseRequestRequest;
use App\Models\MaterialPurchaseRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MaterialPurchaseRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $requests = MaterialPurchaseRequest::query();

        if (strcasecmp($user->department, 'warehouse') !== 0) {
            $requests->whereHas('requesterUser', function (Builder $query) use ($user) {
                $query->where('department', $user->department);
            });
        }

        return response()->json($requests->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        StoreMaterialPurchaseRequestRequest $request,
        MaterialPurchaseRequestImageStorage $imageStorage
    ): JsonResponse {
        $data = $request->validated();
        $data['image'] = $imageStorage->store($data['image'] ?? null);
        $materialPurchaseRequest = MaterialPurchaseRequest::query()->create($data);

        return response()->json($materialPurchaseRequest, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, MaterialPurchaseRequest $mr): JsonResponse
    {
        $user = $request->user();
        $requester = $mr->requesterUser;

        abort_unless(
            strcasecmp($user->department, 'warehouse') === 0
                || strcasecmp($requester->department, $user->department) === 0,
            404
        );

        return response()->json($mr);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateMaterialPurchaseRequestRequest $request,
        MaterialPurchaseRequest $mr,
        MaterialPurchaseRequestImageStorage $imageStorage
    ): JsonResponse {
        $data = $request->validated();

        if (array_key_exists('image', $data)) {
            $data['image'] = $imageStorage->store($data['image']);
        }

        $mr->update($data);

        return response()->json($mr->refresh());
    }
}
