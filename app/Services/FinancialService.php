<?php

namespace App\Services;

use App\Models\Application;
use App\Models\ApplicationAward;
use App\Models\ApplicationAwardAllocation;
use App\Models\DisbursementSchedule;
use App\Models\Disbursement;
use App\Models\FinanceLog;
use Illuminate\Support\Facades\DB;

class FinancialService
{
    /**
     * Create an award for an approved application
     */
    public function createAward($applicationId, array $allocations)
    {
        return DB::transaction(function () use ($applicationId, $allocations) {
            $application = Application::findOrFail($applicationId);
            
            if ($application->status !== 'approved') {
                throw new \Exception('Application must be approved to create an award.');
            }

            // Check if award already exists
            if ($application->award) {
                throw new \Exception('Award already exists for this application.');
            }

            // Validate allocations against budget
            $this->validateAllocations($application->scholarship_id, $allocations);

            // Create the award
            $award = ApplicationAward::create([
                'application_id' => $applicationId,
                'total_amount' => collect($allocations)->sum('amount'),
                'awarded_at' => now(),
            ]);

            // Create allocations
            foreach ($allocations as $allocation) {
                ApplicationAwardAllocation::create([
                    'award_id' => $award->id,
                    'cost_category_id' => $allocation['cost_category_id'],
                    'amount' => $allocation['amount'],
                ]);

                // Log the commitment
                $this->logFinancialAction(
                    'commitment',
                    $award->id,
                    $allocation['cost_category_id'],
                    $allocation['amount'],
                    'Award allocation created'
                );
            }

            return $award;
        });
    }

    /**
     * Create disbursement schedule for an award
     */
    public function createDisbursementSchedule($awardId, array $schedules)
    {
        return DB::transaction(function () use ($awardId, $schedules) {
            $award = ApplicationAward::findOrFail($awardId);
            
            // Validate schedules against committed amounts
            $this->validateDisbursementSchedules($awardId, $schedules);

            foreach ($schedules as $schedule) {
                DisbursementSchedule::create([
                    'award_id' => $awardId,
                    'cost_category_id' => $schedule['cost_category_id'],
                    'amount' => $schedule['amount'],
                    'scheduled_date' => $schedule['scheduled_date'],
                    'description' => $schedule['description'] ?? null,
                ]);
            }

            return $award->disbursementSchedules;
        });
    }

    /**
     * Mark disbursement as paid (idempotent)
     */
    public function markDisbursementAsPaid($disbursementId, $amount, $idempotencyKey)
    {
        return DB::transaction(function () use ($disbursementId, $amount, $idempotencyKey) {
            $disbursement = Disbursement::findOrFail($disbursementId);
            
            // Check idempotency
            if ($disbursement->idempotency_key === $idempotencyKey) {
                return $disbursement; // Already processed
            }

            // Validate payment amount
            $this->validatePaymentAmount($disbursementId, $amount);

            // Update disbursement
            $disbursement->update([
                'amount_paid' => $amount,
                'paid_at' => now(),
                'status' => 'paid',
                'idempotency_key' => $idempotencyKey,
            ]);

            // Log the payment
            $this->logFinancialAction(
                'payment',
                $disbursement->award_id,
                $disbursement->cost_category_id,
                $amount,
                'Disbursement marked as paid'
            );

            return $disbursement;
        });
    }

    /**
     * Validate allocations against budget
     */
    private function validateAllocations($scholarshipId, array $allocations)
    {
        foreach ($allocations as $allocation) {
            $budget = \App\Models\ScholarshipBudget::where('scholarship_id', $scholarshipId)
                ->where('cost_category_id', $allocation['cost_category_id'])
                ->first();

            if (!$budget) {
                throw new \Exception("No budget found for cost category {$allocation['cost_category_id']}");
            }

            // Check committed vs planned
            $committed = ApplicationAwardAllocation::whereHas('award.application', function ($query) use ($scholarshipId) {
                $query->where('scholarship_id', $scholarshipId);
            })
            ->where('cost_category_id', $allocation['cost_category_id'])
            ->sum('amount');

            if (($committed + $allocation['amount']) > $budget->planned_amount) {
                throw new \Exception("Allocation would exceed planned budget for this category.");
            }
        }
    }

    /**
     * Validate disbursement schedules against committed amounts
     */
    private function validateDisbursementSchedules($awardId, array $schedules)
    {
        foreach ($schedules as $schedule) {
            $committed = ApplicationAwardAllocation::where('award_id', $awardId)
                ->where('cost_category_id', $schedule['cost_category_id'])
                ->sum('amount');

            $scheduled = DisbursementSchedule::where('award_id', $awardId)
                ->where('cost_category_id', $schedule['cost_category_id'])
                ->sum('amount');

            if (($scheduled + $schedule['amount']) > $committed) {
                throw new \Exception("Disbursement schedule would exceed committed amount for this category.");
            }
        }
    }

    /**
     * Validate payment amount against scheduled amount
     */
    private function validatePaymentAmount($disbursementId, $amount)
    {
        $disbursement = Disbursement::findOrFail($disbursementId);
        $scheduled = DisbursementSchedule::where('award_id', $disbursement->award_id)
            ->where('cost_category_id', $disbursement->cost_category_id)
            ->sum('amount');

        $paid = Disbursement::where('award_id', $disbursement->award_id)
            ->where('cost_category_id', $disbursement->cost_category_id)
            ->where('status', 'paid')
            ->sum('amount_paid');

        if (($paid + $amount) > $scheduled) {
            throw new \Exception("Payment would exceed scheduled amount for this category.");
        }
    }

    /**
     * Log financial actions for audit trail
     */
    private function logFinancialAction($action, $awardId, $costCategoryId, $amount, $description)
    {
        FinanceLog::create([
            'award_id' => $awardId,
            'cost_category_id' => $costCategoryId,
            'action' => $action,
            'amount' => $amount,
            'description' => $description,
            'logged_at' => now(),
        ]);
    }
} 