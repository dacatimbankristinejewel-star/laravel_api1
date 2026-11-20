<?php

namespace App\Http\Requests\Api\V1;

class ReplaceRestockRequest extends BaseRestockRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.productName' => 'required|string',
            'data.attributes.quantity' => 'required|integer|min:1',
            'data.attributes.reason' => 'required|string',
            'data.attributes.status' => 'required|string|in:pending,approved,rejected',
            'data.relationships' => 'required|array',
            'data.relationships.user' => 'required|array',
            'data.relationships.user.data' => 'required|array',
            'data.relationships.user.data.id' => 'required|integer|exists:users,id',
        ];
    }
}
