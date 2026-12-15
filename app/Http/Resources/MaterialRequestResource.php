<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MaterialRequestResourceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'number' => $this->number,
            'requester' => $this->requester,
            'quantity' => $this->quantity,
            'unit' => $this->unit,
            'description' => $this->description,
            'status' => $this->status,
            'processing' => $this->processing,
        ];
    }
}
