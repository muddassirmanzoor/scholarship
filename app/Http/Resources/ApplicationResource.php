<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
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
            'student_id' => $this->student_id,
            'student' => new UserResource($this->whenLoaded('student')),
            'scholarship' => new ScholarshipResource($this->whenLoaded('scholarship')),
            'status' => $this->status,
            'motivation' => $this->motivation,
            'requested_amount' => $this->requested_amount,
            'documents' => DocumentResource::collection($this->whenLoaded('documents')),
            'review_logs' => ReviewLogResource::collection($this->whenLoaded('reviewLogs')),
            'award' => new ApplicationAwardResource($this->whenLoaded('award')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
