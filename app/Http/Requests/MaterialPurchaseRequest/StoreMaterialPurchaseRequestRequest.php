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
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'number' => ['required', 'string', 'max:255'],
            'requester' => ['required', 'exists:users,id'],
            'quantity' => ['required' ,'integer'],
            'unit' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status' => [],
            'processing' => [],
            'image' => [],
        ];
    }
}
