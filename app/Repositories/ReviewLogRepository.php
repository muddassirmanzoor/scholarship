<?php

namespace App\Repositories;

use App\Models\ReviewLog;

class ReviewLogRepository extends BaseRepository
{
    public function __construct(ReviewLog $model)
    {
        parent::__construct($model);
    }

    public function getApplicationLogs($applicationId)
    {
        return $this->model->with(['admin'])
            ->where('application_id', $applicationId)
            ->orderBy('reviewed_at', 'desc')
            ->get();
    }

    public function getAdminReviewLogs($filters = [])
    {
        $query = $this->model->with(['admin', 'application.student', 'application.scholarship']);

        if (isset($filters['admin_id'])) {
            $query->where('admin_id', $filters['admin_id']);
        }

        if (isset($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (isset($filters['application_id'])) {
            $query->where('application_id', $filters['application_id']);
        }

        if (isset($filters['date_from'])) {
            $query->where('reviewed_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('reviewed_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('reviewed_at', 'desc')->paginate(15);
    }

    public function getReviewLogWithDetails($id)
    {
        return $this->model->with([
            'admin',
            'application.student',
            'application.scholarship'
        ])->find($id);
    }

    public function getReviewLogsByAction($action)
    {
        return $this->model->with(['admin', 'application.student'])
            ->where('action', $action)
            ->orderBy('reviewed_at', 'desc')
            ->get();
    }

    public function getReviewLogsByAdmin($adminId)
    {
        return $this->model->with(['application.student', 'application.scholarship'])
            ->where('admin_id', $adminId)
            ->orderBy('reviewed_at', 'desc')
            ->get();
    }

    public function getRecentReviewLogs($limit = 10)
    {
        return $this->model->with(['admin', 'application.student'])
            ->orderBy('reviewed_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getReviewLogsByDateRange($startDate, $endDate)
    {
        return $this->model->with(['admin', 'application.student'])
            ->whereBetween('reviewed_at', [$startDate, $endDate])
            ->orderBy('reviewed_at', 'desc')
            ->get();
    }
} 