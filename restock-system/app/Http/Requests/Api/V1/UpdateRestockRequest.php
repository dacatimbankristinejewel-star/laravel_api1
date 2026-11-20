<?php

namespace App\Http\Requests\Api\V1;

class UpdateRestockRequest extends BaseRestockRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data.attributes.productName' => 'sometimes|string',
            'data.attributes.quantity' => 'sometimes|integer|min:1',
            'data.attributes.reason' => 'sometimes|nullable|string',
            'data.attributes.status' => 'sometimes|string|in:pending,approved,rejected',
            'data.relationships.user.data.id' => 'sometimes|integer|exists:users,id',
        ];
    }
}
