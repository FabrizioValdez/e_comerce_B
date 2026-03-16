<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
                'name' => 'sometimes|string|max:255',
                'description' => 'nullable|string',
            ];
        }

        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];
    }
}
