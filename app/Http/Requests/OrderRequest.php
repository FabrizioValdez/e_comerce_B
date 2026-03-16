<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $method = $this->method();

        if ($method === 'PUT' || $method === 'PATCH') {
            return [
                'status' => 'sometimes|in:pending,processing,completed,cancelled',
                'shipping_address' => 'nullable|string',
                'notes' => 'nullable|string',
            ];
        }

        return [
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'shipping_address' => 'nullable|string',
            'notes' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Debe incluir al menos un producto.',
            'items.*.product_id.required' => 'Cada item debe tener un product_id válido.',
            'items.*.quantity.min' => 'La cantidad debe ser al menos 1.',
        ];
    }
}
