<?php

namespace App\Http\Resources\Api\Profile;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource {
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array {
        return [
            'id'            => $this->id,
            'avatar'        => $this->avatar,
            'name'          => $this->name,
            'phone_number'  => $this->phone_number,
            'date_of_birth' => $this->date_of_birth,
            'gender'        => $this->gender,
            'user_name'     => $this->user_name,
            'email'         => $this->email,
            'address'       => $this->address,
        ];
    }
}
