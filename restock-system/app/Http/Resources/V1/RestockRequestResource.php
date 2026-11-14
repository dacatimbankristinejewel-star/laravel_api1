<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RestockRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => 'restock-request',
            'id' => (string) $this->id,
            'attributes' => [
                'product_name' => $this->product_name,
                'quantity' => $this->quantity,
                'reason' => $this->reason,
                'status' => $this->status,
                // Ipinapakita lamang ang dates kapag hindi nasa index/list view
                'created_at' => $this->when(! $request->routeIs(['restock-requests.index']), $this->created_at),
                'updated_at' => $this->when(! $request->routeIs(['restock-requests.index']), $this->updated_at),
            ],
            'relationships' => [
                'user' => [
                    'data' => [
                        'type' => 'user',
                        'id' => (string) $this->user_id,
                    ]
                ]
            ],
            'links' => [
                'self' => route('restock-requests.show', ['restock_request' => $this->id]),
            ]
        ];
    }
}
