<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DisbursementResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'schedule' => new DisbursementScheduleResource($this->whenLoaded('schedule')),
            'paid_amount' => $this->paid_amount,
            'idempotency_key' => $this->idempotency_key,
            'payment_date' => $this->payment_date,
            'notes' => $this->notes,
            'receipts' => ReceiptResource::collection($this->whenLoaded('receipts')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
} 