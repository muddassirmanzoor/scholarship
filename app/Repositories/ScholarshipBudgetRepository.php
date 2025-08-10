<?php

namespace App\Repositories;

use App\Models\ScholarshipBudget;

class ScholarshipBudgetRepository extends BaseRepository
{
    public function __construct(ScholarshipBudget $model)
    {
        parent::__construct($model);
    }

    public function getBudgetsByScholarship($scholarshipId)
    {
        return $this->model->with('category')
            ->where('scholarship_id', $scholarshipId)
            ->orderBy('cost_category_id')
            ->get();
    }

    public function getBudgetWithCategory($id)
    {
        return $this->model->with('category')->find($id);
    }

    public function getBudgetByScholarshipAndCategory($scholarshipId, $categoryId)
    {
        return $this->model->where('scholarship_id', $scholarshipId)
            ->where('cost_category_id', $categoryId)
            ->first();
    }

    public function getTotalPlannedBudget($scholarshipId)
    {
        return $this->model->where('scholarship_id', $scholarshipId)
            ->sum('planned_amount');
    }

    public function getBudgetsByCategory($categoryId)
    {
        return $this->model->with('scholarship')
            ->where('cost_category_id', $categoryId)
            ->get();
    }

    public function getBudgetSummary($scholarshipId)
    {
        return $this->model->with('category')
            ->where('scholarship_id', $scholarshipId)
            ->get()
            ->map(function ($budget) {
                return [
                    'category' => $budget->category,
                    'planned_amount' => $budget->planned_amount,
                    'notes' => $budget->notes,
                ];
            });
    }
} 