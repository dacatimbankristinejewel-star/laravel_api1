<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

class StoreRestockRequest extends BaseRestockRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userIdAttr = $this->routeIs('restock-requests.store')
            ? 'data.relationships.user.data.id'
            : 'user';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.productName' => 'required|string',
            'data.attributes.quantity' => 'required|integer|min:1',
            'data.attributes.reason' => 'nullable|string',
            'data.attributes.status' => 'required|string|in:pending,approved,rejected',
            $userIdAttr => 'required|integer|exists:users,id',
        ];

        $user = $this->user();

        if ($user && $user->tokenCan(Abilities::CreateOwnRestockRequest)) {
            $rules[$userIdAttr] .= '|size:' . $user->id;
        }

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        if ($this->routeIs('users.restock-requests.store')) {
            $this->merge([
                'user' => $this->route('user')?->getKey(),
            ]);
        }
    }
}
