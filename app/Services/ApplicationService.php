<?php

namespace App\Services;

use App\Repositories\ApplicationRepository;
use App\Models\Application;
use App\Models\ReviewLog;
use App\Events\ApplicationSubmitted;
use App\Events\ApplicationReviewed;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;

class ApplicationService
{
    protected $applicationRepository;

    public function __construct(ApplicationRepository $applicationRepository)
    {
        $this->applicationRepository = $applicationRepository;
    }

    public function createApplication(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Check if scholarship is still open
            $scholarship = \App\Models\Scholarship::find($data['scholarship_id']);
            if (!$scholarship || $scholarship->deadline < now()) {
                throw new \Exception('Scholarship is closed or does not exist.');
            }

            // Check if student already applied
            $existingApplication = Application::where('student_id', Auth::id())
                ->where('scholarship_id', $data['scholarship_id'])
                ->first();

            if ($existingApplication) {
                throw new \Exception('You have already applied for this scholarship.');
            }

            $data['student_id'] = Auth::id();
            $data['status'] = 'pending';
            $data['submitted_at'] = now();

            $application = $this->applicationRepository->create($data);

            // Dispatch application submitted event
            Event::dispatch(new ApplicationSubmitted($application));

            return $application;
        });
    }

    public function updateApplication($applicationId, array $data)
    {
        return DB::transaction(function () use ($applicationId, $data) {
            $application = $this->applicationRepository->find($applicationId);
            
            if (!$application) {
                throw new \Exception('Application not found.');
            }

            // Update application
            $updatedApplication = $this->applicationRepository->update($applicationId, $data);

            // Create review log if status changed
            if (isset($data['status']) && $data['status'] !== $application->status) {
                ReviewLog::create([
                    'application_id' => $applicationId,
                    'admin_id' => Auth::id(),
                    'action' => 'status_updated',
                    'notes' => $data['notes'] ?? 'Status updated to ' . $data['status'],
                    'reviewed_at' => now(),
                ]);
            }

            return $updatedApplication;
        });
    }

    public function deleteApplication($applicationId)
    {
        return DB::transaction(function () use ($applicationId) {
            $application = $this->applicationRepository->find($applicationId);
            
            if (!$application) {
                throw new \Exception('Application not found.');
            }

            // Check if application can be deleted
            if (in_array($application->status, ['approved', 'under_review'])) {
                throw new \Exception('Cannot delete application that is approved or under review.');
            }

            return $this->applicationRepository->delete($applicationId);
        });
    }

    public function reviewApplication($applicationId, array $data)
    {
        return DB::transaction(function () use ($applicationId, $data) {
            $application = $this->applicationRepository->find($applicationId);
            
            if (!$application) {
                throw new \Exception('Application not found.');
            }

            // Update application status
            $application = $this->applicationRepository->updateStatus(
                $applicationId, 
                $data['status'], 
                Auth::id()
            );

            // Create review log
            $reviewLog = ReviewLog::create([
                'application_id' => $applicationId,
                'admin_id' => Auth::id(),
                'action' => $data['status'],
                'notes' => $data['notes'] ?? null,
                'reviewed_at' => now(),
            ]);

            // Dispatch application reviewed event
            Event::dispatch(new ApplicationReviewed($application, $reviewLog));

            return $application;
        });
    }

    public function getStudentApplications($filters = [])
    {
        return $this->applicationRepository->getStudentApplications(Auth::id(), $filters);
    }

    public function getAdminApplications($filters = [])
    {
        return $this->applicationRepository->getAdminApplications($filters);
    }

    public function getApplication($id)
    {
        $application = $this->applicationRepository->find($id);
        
        // Check access control
        if (Auth::user()->role === 'student' && $application->student_id !== Auth::id()) {
            throw new \Exception('Access denied.');
        }

        return $application;
    }
} 