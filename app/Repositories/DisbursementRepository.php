<?php

namespace App\Repositories;

use App\Models\Disbursement;

class DisbursementRepository extends BaseRepository
{
    public function __construct(Disbursement $model)
    {
        parent::__construct($model);
    }

    public function getAwardDisbursements($awardId)
    {
        return $this->model->with(['schedule.category', 'receipts'])
            ->whereHas('schedule', function ($query) use ($awardId) {
                $query->where('application_award_id', $awardId);
            })
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getAdminDisbursements($filters = [])
    {
        $query = $this->model->with([
            'schedule.category',
            'schedule.award.application.student',
            'schedule.award.application.scholarship',
            'receipts'
        ]);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['cost_category_id'])) {
            $query->whereHas('schedule', function ($q) use ($filters) {
                $q->where('cost_category_id', $filters['cost_category_id']);
            });
        }

        if (isset($filters['scholarship_id'])) {
            $query->whereHas('schedule.award.application', function ($q) use ($filters) {
                $q->where('scholarship_id', $filters['scholarship_id']);
            });
        }

        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }

    public function getDisbursementsByStatus($status)
    {
        return $this->model->with(['schedule.category', 'schedule.award.application.student'])
            ->where('status', $status)
            ->get();
    }

    public function getDisbursementsByCategory($categoryId)
    {
        return $this->model->with(['schedule.award.application.student'])
            ->whereHas('schedule', function ($query) use ($categoryId) {
                $query->where('cost_category_id', $categoryId);
            })
            ->get();
    }

    public function getTotalDisbursedAmount($scholarshipId = null)
    {
        $query = $this->model->where('status', 'paid');

        if ($scholarshipId) {
            $query->whereHas('schedule.award.application', function ($q) use ($scholarshipId) {
                $q->where('scholarship_id', $scholarshipId);
            });
        }

        return $query->sum('amount');
    }

    public function getDisbursementWithDetails($id)
    {
        return $this->model->with([
            'schedule.category',
            'schedule.award.application.student',
            'schedule.award.application.scholarship',
            'receipts',
            'financeLogs'
        ])->find($id);
    }
} 