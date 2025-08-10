<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DisbursementScheduleResource extends JsonResource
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
            'award_id' => $this->award_id,
            'cost_category' => new CostCategoryResource($this->whenLoaded('costCategory')),
            'scheduled_amount' => $this->scheduled_amount,
            'scheduled_date' => $this->scheduled_date,
            'status' => $this->status,
            'remaining_scheduled' => $this->remaining_scheduled,
            'disbursements' => DisbursementResource::collection($this->whenLoaded('disbursements')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
} 