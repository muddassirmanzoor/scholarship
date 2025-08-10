<?php

namespace App\Services;

use App\Repositories\ApplicationAwardRepository;
use App\Models\ApplicationAward;
use App\Models\ApplicationAwardAllocation;
use App\Models\ScholarshipBudget;
use App\Events\AwardCreated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;

class ApplicationAwardService
{
    protected $applicationAwardRepository;

    public function __construct(ApplicationAwardRepository $applicationAwardRepository)
    {
        $this->applicationAwardRepository = $applicationAwardRepository;
    }

    public function createAward($applicationId, array $data)
    {
        return DB::transaction(function () use ($applicationId, $data) {
            // Check if application exists and is approved
            $application = \App\Models\Application::with('scholarship')->find($applicationId);
            if (!$application) {
                throw new \Exception('Application not found.');
            }

            if ($application->status !== 'approved') {
                throw new \Exception('Application must be approved before creating an award.');
            }

            // Check if award already exists
            $existingAward = ApplicationAward::where('application_id', $applicationId)->first();
            if ($existingAward) {
                throw new \Exception('Award already exists for this application.');
            }

            // Create the award
            $award = $this->applicationAwardRepository->create([
                'application_id' => $applicationId,
                'total_amount' => $data['total_amount'],
                'award_date' => now(),
                'status' => 'active',
            ]);

            // Create allocations for each cost category
            foreach ($data['allocations'] as $allocationData) {
                $this->createAllocation($award->id, $allocationData);
            }

            // Dispatch award created event
            Event::dispatch(new AwardCreated($award));

            return $award->load('allocations.category');
        });
    }

    public function createAllocation($awardId, array $allocationData)
    {
        return DB::transaction(function () use ($awardId, $allocationData) {
            $award = ApplicationAward::find($awardId);
            if (!$award) {
                throw new \Exception('Award not found.');
            }

            // Validate allocation amount against budget
            $budget = ScholarshipBudget::where('scholarship_id', $award->application->scholarship_id)
                ->where('cost_category_id', $allocationData['cost_category_id'])
                ->first();

            if (!$budget) {
                throw new \Exception('Budget not found for this cost category.');
            }

            // Check if allocation exceeds remaining budget
            $existingAllocations = ApplicationAwardAllocation::whereHas('award', function($q) use ($award) {
                $q->whereHas('application', function($q2) use ($award) {
                    $q2->where('scholarship_id', $award->application->scholarship_id);
                });
            })->where('cost_category_id', $allocationData['cost_category_id'])
            ->sum('committed_amount');

            if (($existingAllocations + $allocationData['committed_amount']) > $budget->planned_amount) {
                throw new \Exception('Allocation would exceed planned budget for this category.');
            }

            // Update the budget committed amount
            $budget->increment('committed_amount', $allocationData['committed_amount']);

            return ApplicationAwardAllocation::create([
                'award_id' => $awardId,
                'cost_category_id' => $allocationData['cost_category_id'],
                'committed_amount' => $allocationData['committed_amount'],
            ]);
        });
    }

    public function getStudentAwards($studentId)
    {
        return $this->applicationAwardRepository->getStudentAwards($studentId);
    }

    public function getAward($id)
    {
        return $this->applicationAwardRepository->find($id);
    }

    public function updateAward($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $award = $this->applicationAwardRepository->find($id);
            if (!$award) {
                throw new \Exception('Award not found.');
            }

            // Only allow updates to certain fields
            $allowedFields = ['notes', 'status'];
            $updateData = array_intersect_key($data, array_flip($allowedFields));

            return $this->applicationAwardRepository->update($id, $updateData);
        });
    }

    public function deleteAward($id)
    {
        return DB::transaction(function () use ($id) {
            $award = $this->applicationAwardRepository->find($id);
            if (!$award) {
                throw new \Exception('Award not found.');
            }

            // Check if disbursements exist
            if ($award->disbursements()->count() > 0) {
                throw new \Exception('Cannot delete award with existing disbursements.');
            }

            // Delete allocations
            $award->allocations()->delete();

            return $this->applicationAwardRepository->delete($id);
        });
    }
} 