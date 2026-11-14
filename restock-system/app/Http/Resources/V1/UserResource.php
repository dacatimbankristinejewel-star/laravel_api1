<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'user',
            'id' => (string) $this->id,
            'attributes' => [
                'name' => $this->name,
                'email' => $this->email,
                // Kinukuha lang ang mga ito kapag nasa authors o users endpoint
                $this->mergeWhen($request->routeIs(['authors.*', 'users.*']), [
                    'email_verified_at' => $this->email_verified_at,
                    'created_at' => $this->created_at,
                    'updated_at' => $this->updated_at,
                ]),
            ],
            'links' => [
                'self' => route('authors.show', ['author' => $this->id]),
            ]
        ];
    }
}
