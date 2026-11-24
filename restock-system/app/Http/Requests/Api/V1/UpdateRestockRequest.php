<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

class UpdateRestockRequest extends BaseRestockRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'data.attributes.productName' => 'sometimes|string',
            'data.attributes.quantity' => 'sometimes|integer|min:1',
            'data.attributes.reason' => 'sometimes|nullable|string',
            'data.attributes.status' => 'sometimes|string|in:pending,approved,rejected',
            'data.relationships.user.data.id' => 'sometimes|integer|exists:users,id',
        ];

        if ($this->user() && $this->user()->tokenCan(Abilities::UpdateOwnRestockRequest)) {
            $rules['data.relationships.user.data.id'] = 'prohibited';
        }

        return $rules;
    }
}
