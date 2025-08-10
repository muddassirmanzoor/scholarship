<?php

namespace App\Services;

use App\Repositories\ScholarshipBudgetRepository;
use App\Models\ScholarshipBudget;
use App\Models\ApplicationAwardAllocation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ScholarshipBudgetService
{
    protected $scholarshipBudgetRepository;

    public function __construct(ScholarshipBudgetRepository $scholarshipBudgetRepository)
    {
        $this->scholarshipBudgetRepository = $scholarshipBudgetRepository;
    }

    public function createBudget($scholarshipId, array $data)
    {
        return DB::transaction(function () use ($scholarshipId, $data) {
            // Check if budget already exists for this category
            $existingBudget = ScholarshipBudget::where('scholarship_id', $scholarshipId)
                ->where('cost_category_id', $data['cost_category_id'])
                ->first();

            if ($existingBudget) {
                throw new \Exception('Budget already exists for this cost category.');
            }

            return $this->scholarshipBudgetRepository->create([
                'scholarship_id' => $scholarshipId,
                'cost_category_id' => $data['cost_category_id'],
                'planned_amount' => $data['planned_amount'],
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function updateBudget($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $budget = ScholarshipBudget::find($id);
            if (!$budget) {
                throw new \Exception('Budget not found.');
            }

            // Check if reducing budget would affect committed amounts
            if (isset($data['planned_amount']) && $data['planned_amount'] < $budget->planned_amount) {
                $committedAmount = ApplicationAwardAllocation::where('scholarship_id', $budget->scholarship_id)
                    ->where('cost_category_id', $budget->cost_category_id)
                    ->sum('amount');

                if ($data['planned_amount'] < $committedAmount) {
                    throw new \Exception('Cannot reduce budget below committed amount.');
                }
            }

            return $this->scholarshipBudgetRepository->update($id, $data);
        });
    }

    public function deleteBudget($id)
    {
        return DB::transaction(function () use ($id) {
            $budget = ScholarshipBudget::find($id);
            if (!$budget) {
                throw new \Exception('Budget not found.');
            }

            // Check if budget has committed amounts
            $committedAmount = ApplicationAwardAllocation::where('scholarship_id', $budget->scholarship_id)
                ->where('cost_category_id', $budget->cost_category_id)
                ->sum('amount');

            if ($committedAmount > 0) {
                throw new \Exception('Cannot delete budget with committed amounts.');
            }

            return $this->scholarshipBudgetRepository->delete($id);
        });
    }

    public function getBudgetSummary($scholarshipId)
    {
        $budgets = $this->scholarshipBudgetRepository->getBudgetsByScholarship($scholarshipId);
        
        $summary = [];
        foreach ($budgets as $budget) {
            $committedAmount = ApplicationAwardAllocation::where('scholarship_id', $scholarshipId)
                ->where('cost_category_id', $budget->cost_category_id)
                ->sum('amount');

            $scheduledAmount = \App\Models\DisbursementSchedule::whereHas('award.application', function ($query) use ($scholarshipId) {
                $query->where('scholarship_id', $scholarshipId);
            })->where('cost_category_id', $budget->cost_category_id)
                ->sum('amount');

            $paidAmount = \App\Models\Disbursement::whereHas('schedule.award.application', function ($query) use ($scholarshipId) {
                $query->where('scholarship_id', $scholarshipId);
            })->whereHas('schedule', function ($query) use ($budget) {
                $query->where('cost_category_id', $budget->cost_category_id);
            })->where('status', 'paid')
                ->sum('amount');

            $summary[] = [
                'cost_category' => $budget->category,
                'planned_amount' => $budget->planned_amount,
                'committed_amount' => $committedAmount,
                'scheduled_amount' => $scheduledAmount,
                'paid_amount' => $paidAmount,
                'remaining_planned' => $budget->planned_amount - $committedAmount,
                'remaining_committed' => $committedAmount - $scheduledAmount,
                'remaining_scheduled' => $scheduledAmount - $paidAmount,
            ];
        }

        return $summary;
    }

    public function getBudget($id)
    {
        return $this->scholarshipBudgetRepository->find($id);
    }

    public function getBudgetsByScholarship($scholarshipId)
    {
        return $this->scholarshipBudgetRepository->getBudgetsByScholarship($scholarshipId);
    }

    public function validateBudgetAllocation($scholarshipId, $categoryId, $amount)
    {
        $budget = ScholarshipBudget::where('scholarship_id', $scholarshipId)
            ->where('cost_category_id', $categoryId)
            ->first();

        if (!$budget) {
            throw new \Exception('Budget not found for this cost category.');
        }

        $committedAmount = ApplicationAwardAllocation::where('scholarship_id', $scholarshipId)
            ->where('cost_category_id', $categoryId)
            ->sum('amount');

        if (($committedAmount + $amount) > $budget->planned_amount) {
            throw new \Exception('Allocation would exceed planned budget.');
        }

        return true;
    }
} 