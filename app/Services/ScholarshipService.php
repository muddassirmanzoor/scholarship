<?php

namespace App\Services;

use App\Repositories\ScholarshipRepository;
use App\Models\Scholarship;
use App\Models\ScholarshipBudget;
use Illuminate\Support\Facades\DB;

class ScholarshipService
{
    protected $scholarshipRepository;

    public function __construct(ScholarshipRepository $scholarshipRepository)
    {
        $this->scholarshipRepository = $scholarshipRepository;
    }

    public function createScholarship(array $data)
    {
        return DB::transaction(function () use ($data) {
            $scholarship = $this->scholarshipRepository->create($data);
            
            // Create default budgets if provided
            if (isset($data['budgets'])) {
                foreach ($data['budgets'] as $budgetData) {
                    ScholarshipBudget::create([
                        'scholarship_id' => $scholarship->id,
                        'cost_category_id' => $budgetData['cost_category_id'],
                        'planned_amount' => $budgetData['planned_amount'],
                    ]);
                }
            }

            return $scholarship;
        });
    }

    public function updateScholarship($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $scholarship = $this->scholarshipRepository->find($id);
            
            if (!$scholarship) {
                throw new \Exception('Scholarship not found.');
            }

            // Check if scholarship has active applications
            if (isset($data['status']) && $data['status'] === 'inactive') {
                $activeApplications = $scholarship->applications()
                    ->whereIn('status', ['pending', 'under_review', 'approved'])
                    ->count();
                
                if ($activeApplications > 0) {
                    throw new \Exception('Cannot deactivate scholarship with active applications.');
                }
            }

            return $this->scholarshipRepository->update($id, $data);
        });
    }

    public function deleteScholarship($id)
    {
        return DB::transaction(function () use ($id) {
            $scholarship = $this->scholarshipRepository->find($id);
            
            if (!$scholarship) {
                throw new \Exception('Scholarship not found.');
            }

            // Check if scholarship has any applications
            $applicationsCount = $scholarship->applications()->count();
            if ($applicationsCount > 0) {
                throw new \Exception('Cannot delete scholarship with existing applications.');
            }

            // Delete associated budgets
            $scholarship->budgets()->delete();

            return $this->scholarshipRepository->delete($id);
        });
    }

    public function getActiveScholarships()
    {
        return $this->scholarshipRepository->getActiveScholarships();
    }

    public function getScholarshipWithBudget($id)
    {
        return $this->scholarshipRepository->getScholarshipWithBudget($id);
    }
} 