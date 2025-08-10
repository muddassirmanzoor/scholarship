<?php

namespace App\Repositories;

use App\Models\ApplicationAward;

class ApplicationAwardRepository extends BaseRepository
{
    public function __construct(ApplicationAward $model)
    {
        parent::__construct($model);
    }

    public function getStudentAwards($studentId)
    {
        return $this->model->with(['application.scholarship', 'allocations.category'])
            ->whereHas('application', function ($query) use ($studentId) {
                $query->where('student_id', $studentId);
            })
            ->orderBy('awarded_at', 'desc')
            ->get();
    }

    public function getAwardWithDetails($id)
    {
        return $this->model->with([
            'application.student',
            'application.scholarship',
            'allocations.category',
            'disbursements.schedule'
        ])->find($id);
    }

    public function getAwardsByScholarship($scholarshipId)
    {
        return $this->model->with(['application.student', 'allocations.category'])
            ->whereHas('application', function ($query) use ($scholarshipId) {
                $query->where('scholarship_id', $scholarshipId);
            })
            ->get();
    }

    public function getAwardsByStatus($status)
    {
        return $this->model->with(['application.student', 'application.scholarship'])
            ->where('status', $status)
            ->get();
    }

    public function getTotalAwardedAmount($scholarshipId)
    {
        return $this->model->whereHas('application', function ($query) use ($scholarshipId) {
            $query->where('scholarship_id', $scholarshipId);
        })->sum('total_amount');
    }
} 