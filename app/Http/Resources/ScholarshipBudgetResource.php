<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScholarshipBudgetResource extends JsonResource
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
            'scholarship_id' => $this->scholarship_id,
            'cost_category' => new CostCategoryResource($this->whenLoaded('costCategory')),
            'planned_amount' => $this->planned_amount,
            'committed_amount' => $this->committed_amount,
            'remaining_budget' => $this->planned_amount - $this->committed_amount,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
} 