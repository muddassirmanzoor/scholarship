<?php

namespace App\Repositories;

use App\Models\Receipt;
use App\Models\Disbursement;

class ReceiptRepository extends BaseRepository
{
    public function __construct(Receipt $model)
    {
        parent::__construct($model);
    }

    /**
     * Get receipts for a disbursement
     */
    public function getDisbursementReceipts($disbursementId, $filters = [])
    {
        $query = $this->model->where('disbursement_id', $disbursementId);

        // Apply filters
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['uploaded_by'])) {
            $query->where('uploaded_by', $filters['uploaded_by']);
        }

        if (isset($filters['date_from'])) {
            $query->where('uploaded_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('uploaded_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('uploaded_at', 'desc')->paginate(15);
    }

    /**
     * Get receipts by status
     */
    public function getReceiptsByStatus($status, $filters = [])
    {
        $query = $this->model->where('status', $status);

        // Apply filters
        if (isset($filters['disbursement_id'])) {
            $query->where('disbursement_id', $filters['disbursement_id']);
        }

        if (isset($filters['uploaded_by'])) {
            $query->where('uploaded_by', $filters['uploaded_by']);
        }

        if (isset($filters['verified_by'])) {
            $query->where('verified_by', $filters['verified_by']);
        }

        return $query->orderBy('uploaded_at', 'desc')->paginate(15);
    }

    /**
     * Get receipts uploaded by a user
     */
    public function getUserReceipts($userId, $filters = [])
    {
        $query = $this->model->where('uploaded_by', $userId);

        // Apply filters
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['disbursement_id'])) {
            $query->where('disbursement_id', $filters['disbursement_id']);
        }

        return $query->orderBy('uploaded_at', 'desc')->paginate(15);
    }

    /**
     * Get receipts verified by an admin
     */
    public function getAdminVerifiedReceipts($adminId, $filters = [])
    {
        $query = $this->model->where('verified_by', $adminId);

        // Apply filters
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['date_from'])) {
            $query->where('verified_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('verified_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('verified_at', 'desc')->paginate(15);
    }

    /**
     * Get receipt statistics
     */
    public function getReceiptStatistics()
    {
        return [
            'total_receipts' => $this->model->count(),
            'receipts_by_status' => $this->model->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray(),
            'receipts_by_month' => $this->model->selectRaw('DATE_FORMAT(uploaded_at, "%Y-%m") as month, COUNT(*) as count')
                ->groupBy('month')
                ->orderBy('month', 'desc')
                ->limit(12)
                ->pluck('count', 'month')
                ->toArray(),
            'total_amount_receipted' => $this->model->where('status', 'verified')->sum('amount'),
            'pending_verification_count' => $this->model->where('status', 'pending_verification')->count(),
        ];
    }

    /**
     * Search receipts
     */
    public function searchReceipts($searchTerm, $filters = [])
    {
        $query = $this->model->where(function ($q) use ($searchTerm) {
            $q->where('original_name', 'like', '%' . $searchTerm . '%')
              ->orWhere('description', 'like', '%' . $searchTerm . '%');
        });

        // Apply filters
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['disbursement_id'])) {
            $query->where('disbursement_id', $filters['disbursement_id']);
        }

        if (isset($filters['uploaded_by'])) {
            $query->where('uploaded_by', $filters['uploaded_by']);
        }

        return $query->orderBy('uploaded_at', 'desc')->paginate(15);
    }

    /**
     * Get receipts for financial reporting
     */
    public function getReceiptsForReporting($filters = [])
    {
        $query = $this->model->with([
            'disbursement.award.application.scholarship',
            'disbursement.award.application.student',
            'disbursement.costCategory'
        ]);

        // Apply filters
        if (isset($filters['scholarship_id'])) {
            $query->whereHas('disbursement.award.application', function ($q) use ($filters) {
                $q->where('scholarship_id', $filters['scholarship_id']);
            });
        }

        if (isset($filters['cost_category_id'])) {
            $query->whereHas('disbursement', function ($q) use ($filters) {
                $q->where('cost_category_id', $filters['cost_category_id']);
            });
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['date_from'])) {
            $query->where('uploaded_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('uploaded_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('uploaded_at', 'desc')->paginate(15);
    }
} 