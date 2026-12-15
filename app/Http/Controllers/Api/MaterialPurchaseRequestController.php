<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MaterialPurchaseRequest\StoreMaterialPurchaseRequestRequest;
use App\Http\Requests\MaterialPurchaseRequest\UpdateMaterialPurchaseRequestRequest;
use App\Models\MaterialPurchaseRequest;


class MaterialPurchaseRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMaterialPurchaseRequestRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(MaterialPurchaseRequest $materialPurchaseRequest)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateMaterialPurchaseRequestRequest $request, MaterialPurchaseRequest $materialPurchaseRequest)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MaterialPurchaseRequest $materialPurchaseRequest)
    {
        //
    }
}
