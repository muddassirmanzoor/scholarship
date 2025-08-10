<?php

namespace App\Services;

use App\Repositories\ReviewLogRepository;
use App\Models\ReviewLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReviewLogService
{
    protected $reviewLogRepository;

    public function __construct(ReviewLogRepository $reviewLogRepository)
    {
        $this->reviewLogRepository = $reviewLogRepository;
    }

    public function createReviewLog($applicationId, array $data)
    {
        return DB::transaction(function () use ($applicationId, $data) {
            // Validate application exists
            $application = \App\Models\Application::find($applicationId);
            if (!$application) {
                throw new \Exception('Application not found.');
            }

            // Create review log
            return ReviewLog::create([
                'application_id' => $applicationId,
                'admin_id' => Auth::id(),
                'action' => $data['action'],
                'notes' => $data['notes'] ?? null,
                'reviewed_at' => now(),
                'status_before' => $application->status,
                'status_after' => $data['status_after'] ?? $application->status,
            ]);
        });
    }

    public function getApplicationLogs($applicationId)
    {
        return $this->reviewLogRepository->getApplicationLogs($applicationId);
    }

    public function getAdminReviewLogs($filters = [])
    {
        return $this->reviewLogRepository->getAdminReviewLogs($filters);
    }

    public function getReviewLog($id)
    {
        return $this->reviewLogRepository->find($id);
    }

    public function updateReviewLog($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $reviewLog = ReviewLog::find($id);
            if (!$reviewLog) {
                throw new \Exception('Review log not found.');
            }

            // Only allow updates to certain fields
            $allowedFields = ['notes'];
            $updateData = array_intersect_key($data, array_flip($allowedFields));

            return $this->reviewLogRepository->update($id, $updateData);
        });
    }

    public function deleteReviewLog($id)
    {
        return DB::transaction(function () use ($id) {
            $reviewLog = ReviewLog::find($id);
            if (!$reviewLog) {
                throw new \Exception('Review log not found.');
            }

            // Check if review log can be deleted (e.g., not older than 24 hours)
            if ($reviewLog->created_at->diffInHours(now()) > 24) {
                throw new \Exception('Review log cannot be deleted after 24 hours.');
            }

            return $this->reviewLogRepository->delete($id);
        });
    }

    public function getReviewSummary($applicationId)
    {
        $logs = $this->reviewLogRepository->getApplicationLogs($applicationId);
        
        $summary = [
            'total_reviews' => $logs->count(),
            'first_review' => $logs->first(),
            'last_review' => $logs->last(),
            'status_changes' => $logs->where('action', 'like', '%status%')->count(),
            'approvals' => $logs->where('action', 'approved')->count(),
            'rejections' => $logs->where('action', 'rejected')->count(),
            'reviewers' => $logs->pluck('admin_id')->unique()->count(),
        ];

        return $summary;
    }
} 