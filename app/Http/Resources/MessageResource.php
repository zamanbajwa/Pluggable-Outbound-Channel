<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        //return parent::toArray($request);
        
        return [
            'id' => $this->id,
            'recipient' => $this->recipient,
            'body' => $this->body,
            'status' => $this->status,
            'sent_at' => $this->sent_at,
        ];
    }
}
