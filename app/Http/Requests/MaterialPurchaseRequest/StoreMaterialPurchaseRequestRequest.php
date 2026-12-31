<?php

namespace App\Http\Requests\MaterialPurchaseRequest;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMaterialPurchaseRequestRequest extends FormRequest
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
        return [
            'number' => ['required', 'string', 'max:255', 'unique:material_purchase_request,number'],
            'requester' => ['required', 'integer', 'exists:users,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status' => ['sometimes', 'in:processing,pending,completed,canceled'],
            'image' => ['sometimes', 'nullable', 'image', 'max:10240'],
            'remarks' => ['nullable', 'string'],
        ];
    }
}
