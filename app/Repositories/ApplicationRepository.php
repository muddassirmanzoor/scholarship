<?php

namespace App\Repositories;

use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class ApplicationRepository extends BaseRepository
{
    public function __construct(Application $model)
    {
        parent::__construct($model);
    }

    public function getStudentApplications($studentId, $filters = [])
    {
        $query = $this->model->with(['scholarship'])
            ->where('student_id', $studentId);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->paginate(15);
    }

    public function getAdminApplications($filters = [])
    {
        $query = $this->model->with(['student', 'scholarship']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['scholarship_id'])) {
            $query->where('scholarship_id', $filters['scholarship_id']);
        }

        if (isset($filters['student_id'])) {
            $query->where('student_id', $filters['student_id']);
        }

        return $query->paginate(15);
    }

    public function getActiveApplications($scholarshipId = null)
    {
        $query = $this->model->with(['student', 'scholarship'])
            ->whereIn('status', ['pending', 'under_review']);

        if ($scholarshipId) {
            $query->where('scholarship_id', $scholarshipId);
        }

        return $query->get();
    }

    public function updateStatus($id, $status, $adminId)
    {
        $application = $this->find($id);
        if ($application) {
            $application->update(['status' => $status]);
            return $application;
        }
        return null;
    }
} 