<?php

namespace App\Repositories;

use App\Models\Scholarship;

class ScholarshipRepository extends BaseRepository
{
    public function __construct(Scholarship $model)
    {
        parent::__construct($model);
    }

    public function getActiveScholarships()
    {
        return $this->model->where('deadline', '>', now())
            ->where('status', 'active')
            ->orderBy('deadline', 'asc')
            ->get();
    }

    public function getScholarshipWithBudget($id)
    {
        return $this->model->with(['budgets.category'])->find($id);
    }

    public function getScholarshipApplications($scholarshipId)
    {
        $scholarship = $this->find($scholarshipId);
        if ($scholarship) {
            return $scholarship->applications()->with(['student'])->get();
        }
        return collect();
    }
} 