<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalesManagementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'customers' => $this->users->map(fn (User $customer): array => [
                'id' => $customer->id,
                'uuid' => $customer->uuid,
                'name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone,
            ]),
            'project' => [
                'id' => $this->id,
                'name' => $this->name,
                'type' => $this->type,
                'description' => $this->descreption,
                'status' => $this->status,
                'created_at' => $this->created_at,
            ],
            'customer' => [
                'uuid' => $this->user->uuid,
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
            ],
        ];
    }
}
