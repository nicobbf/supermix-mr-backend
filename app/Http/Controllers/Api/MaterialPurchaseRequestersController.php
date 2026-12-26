<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MaterialPurchaseRequestersController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $users = User::all([
            'id',
            'department'
        ]);

        return response()->json($users);
    }
}
