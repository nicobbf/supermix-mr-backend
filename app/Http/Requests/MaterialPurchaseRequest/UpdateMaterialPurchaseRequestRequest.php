<?php

namespace App\Http\Requests\MaterialPurchaseRequest;

use App\Models\MaterialPurchaseRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMaterialPurchaseRequestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return strcasecmp($this->user()?->department ?? '', 'warehouse') === 0;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var MaterialPurchaseRequest $materialPurchaseRequest */
        $materialPurchaseRequest = $this->route('mr');

        return [
            'number' => ['sometimes', 'string', 'max:255', Rule::unique('material_purchase_request', 'number')->ignore($materialPurchaseRequest)],
            'requester' => ['sometimes', 'integer', 'exists:users,id'],
            'quantity' => ['sometimes', 'integer', 'min:1'],
            'unit' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'status' => ['sometimes', 'in:processing,pending,completed,canceled'],
            'image' => ['sometimes', 'nullable', 'image', 'max:10240'],
            'remarks' => ['sometimes', 'nullable', 'string'],
        ];
    }
}
