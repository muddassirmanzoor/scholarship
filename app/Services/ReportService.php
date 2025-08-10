<?php

namespace App\Services;

use App\Models\Scholarship;
use App\Models\ApplicationAward;
use App\Models\ScholarshipBudget;
use App\Models\ApplicationAwardAllocation;
use App\Models\DisbursementSchedule;
use App\Models\Disbursement;
use App\Models\Receipt;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Generate scholarship-level financial report
     */
    public function generateScholarshipReport($scholarshipId)
    {
        $scholarship = Scholarship::findOrFail($scholarshipId);
        
        $budgets = $scholarship->budgets()->with('costCategory')->get();
        $awards = $scholarship->applications()
            ->where('status', 'approved')
            ->with(['award.allocations', 'award.disbursementSchedules', 'award.disbursements'])
            ->get();

        $report = [
            'scholarship' => [
                'id' => $scholarship->id,
                'name' => $scholarship->name,
                'status' => $scholarship->status,
                'deadline' => $scholarship->deadline,
            ],
            'financial_summary' => $this->calculateFinancialSummary($budgets, $awards),
            'cost_category_breakdown' => $this->getCostCategoryBreakdown($budgets, $awards),
            'award_summary' => $this->getAwardSummary($awards),
        ];

        return $report;
    }

    /**
     * Generate award-level financial report
     */
    public function generateAwardReport($awardId)
    {
        $award = ApplicationAward::with([
            'application.scholarship',
            'application.student',
            'allocations.costCategory',
            'disbursementSchedules',
            'disbursements.receipts'
        ])->findOrFail($awardId);

        $report = [
            'award' => [
                'id' => $award->id,
                'total_amount' => $award->total_amount,
                'awarded_at' => $award->awarded_at,
            ],
            'application' => [
                'id' => $award->application->id,
                'student_name' => $award->application->student->name,
                'scholarship_name' => $award->application->scholarship->name,
            ],
            'allocations' => $this->getAllocationBreakdown($award),
            'disbursement_status' => $this->getDisbursementStatus($award),
            'receipt_status' => $this->getReceiptStatus($award),
        ];

        return $report;
    }

    /**
     * Generate comprehensive financial dashboard
     */
    public function generateFinancialDashboard()
    {
        $totalScholarships = Scholarship::count();
        $activeScholarships = Scholarship::where('status', 'active')->count();
        $totalApplications = \App\Models\Application::count();
        $approvedApplications = \App\Models\Application::where('status', 'approved')->count();
        $totalAwards = ApplicationAward::count();

        $financialMetrics = $this->calculateOverallFinancialMetrics();

        return [
            'overview' => [
                'total_scholarships' => $totalScholarships,
                'active_scholarships' => $activeScholarships,
                'total_applications' => $totalApplications,
                'approved_applications' => $approvedApplications,
                'total_awards' => $totalAwards,
                'approval_rate' => $totalApplications > 0 ? round(($approvedApplications / $totalApplications) * 100, 2) : 0,
            ],
            'financial_metrics' => $financialMetrics,
            'recent_activity' => $this->getRecentActivity(),
        ];
    }

    /**
     * Calculate financial summary for a scholarship
     */
    private function calculateFinancialSummary($budgets, $awards)
    {
        $totalPlanned = $budgets->sum('planned_amount');
        $totalCommitted = 0;
        $totalScheduled = 0;
        $totalPaid = 0;
        $totalReceipted = 0;

        foreach ($awards as $award) {
            if ($award->award) {
                $totalCommitted += $award->award->total_amount;
                
                foreach ($award->award->disbursementSchedules as $schedule) {
                    $totalScheduled += $schedule->amount;
                }
                
                foreach ($award->award->disbursements as $disbursement) {
                    if ($disbursement->status === 'paid') {
                        $totalPaid += $disbursement->amount_paid;
                        
                        if ($disbursement->receipt && $disbursement->receipt->status === 'verified') {
                            $totalReceipted += $disbursement->receipt->amount;
                        }
                    }
                }
            }
        }

        return [
            'planned_budget' => $totalPlanned,
            'committed_amount' => $totalCommitted,
            'scheduled_amount' => $totalScheduled,
            'paid_amount' => $totalPaid,
            'receipted_amount' => $totalReceipted,
            'remaining_budget' => $totalPlanned - $totalCommitted,
            'utilization_rate' => $totalPlanned > 0 ? round(($totalCommitted / $totalPlanned) * 100, 2) : 0,
        ];
    }

    /**
     * Get cost category breakdown
     */
    private function getCostCategoryBreakdown($budgets, $awards)
    {
        $breakdown = [];

        foreach ($budgets as $budget) {
            $categoryName = $budget->costCategory->name;
            $planned = $budget->planned_amount;
            $committed = 0;
            $scheduled = 0;
            $paid = 0;
            $receipted = 0;

            foreach ($awards as $award) {
                if ($award->award) {
                    $allocation = $award->award->allocations
                        ->where('cost_category_id', $budget->cost_category_id)
                        ->first();
                    
                    if ($allocation) {
                        $committed += $allocation->amount;
                    }

                    $schedule = $award->award->disbursementSchedules
                        ->where('cost_category_id', $budget->cost_category_id)
                        ->sum('amount');
                    $scheduled += $schedule;

                    $disbursement = $award->award->disbursements
                        ->where('cost_category_id', $budget->cost_category_id)
                        ->where('status', 'paid')
                        ->sum('amount_paid');
                    $paid += $disbursement;

                    $receipt = $award->award->disbursements
                        ->where('cost_category_id', $budget->cost_category_id)
                        ->where('status', 'paid')
                        ->filter(function ($d) {
                            return $d->receipt && $d->receipt->status === 'verified';
                        })
                        ->sum(function ($d) {
                            return $d->receipt->amount;
                        });
                    $receipted += $receipt;
                }
            }

            $breakdown[] = [
                'category' => $categoryName,
                'planned' => $planned,
                'committed' => $committed,
                'scheduled' => $scheduled,
                'paid' => $paid,
                'receipted' => $receipted,
                'remaining' => $planned - $committed,
                'utilization' => $planned > 0 ? round(($committed / $planned) * 100, 2) : 0,
            ];
        }

        return $breakdown;
    }

    /**
     * Get award summary
     */
    private function getAwardSummary($awards)
    {
        $totalAwards = 0;
        $totalAmount = 0;
        $averageAmount = 0;

        foreach ($awards as $award) {
            if ($award->award) {
                $totalAwards++;
                $totalAmount += $award->award->total_amount;
            }
        }

        if ($totalAwards > 0) {
            $averageAmount = round($totalAmount / $totalAwards, 2);
        }

        return [
            'total_awards' => $totalAwards,
            'total_amount' => $totalAmount,
            'average_amount' => $averageAmount,
        ];
    }

    /**
     * Get allocation breakdown for an award
     */
    private function getAllocationBreakdown($award)
    {
        $breakdown = [];

        foreach ($award->allocations as $allocation) {
            $scheduled = $award->disbursementSchedules
                ->where('cost_category_id', $allocation->cost_category_id)
                ->sum('amount');
            
            $paid = $award->disbursements
                ->where('cost_category_id', $allocation->cost_category_id)
                ->where('status', 'paid')
                ->sum('amount_paid');

            $breakdown[] = [
                'category' => $allocation->costCategory->name,
                'allocated' => $allocation->amount,
                'scheduled' => $scheduled,
                'paid' => $paid,
                'remaining' => $allocation->amount - $paid,
            ];
        }

        return $breakdown;
    }

    /**
     * Get disbursement status for an award
     */
    private function getDisbursementStatus($award)
    {
        $totalScheduled = $award->disbursementSchedules->sum('amount');
        $totalPaid = $award->disbursements->where('status', 'paid')->sum('amount_paid');
        $totalPending = $award->disbursements->where('status', 'pending')->sum('amount');

        return [
            'total_scheduled' => $totalScheduled,
            'total_paid' => $totalPaid,
            'total_pending' => $totalPending,
            'completion_rate' => $totalScheduled > 0 ? round(($totalPaid / $totalScheduled) * 100, 2) : 0,
        ];
    }

    /**
     * Get receipt status for an award
     */
    private function getReceiptStatus($award)
    {
        $totalPaid = $award->disbursements->where('status', 'paid')->sum('amount_paid');
        $totalReceipted = $award->disbursements
            ->where('status', 'paid')
            ->filter(function ($d) {
                return $d->receipt && $d->receipt->status === 'verified';
            })
            ->sum(function ($d) {
                return $d->receipt->amount;
            });

        return [
            'total_paid' => $totalPaid,
            'total_receipted' => $totalReceipted,
            'receipt_rate' => $totalPaid > 0 ? round(($totalReceipted / $totalPaid) * 100, 2) : 0,
        ];
    }

    /**
     * Calculate overall financial metrics
     */
    private function calculateOverallFinancialMetrics()
    {
        $totalPlanned = ScholarshipBudget::sum('planned_amount');
        $totalCommitted = ApplicationAwardAllocation::sum('amount');
        $totalScheduled = DisbursementSchedule::sum('amount');
        $totalPaid = Disbursement::where('status', 'paid')->sum('amount_paid');
        $totalReceipted = Receipt::where('status', 'verified')->sum('amount');

        return [
            'total_planned_budget' => $totalPlanned,
            'total_committed' => $totalCommitted,
            'total_scheduled' => $totalScheduled,
            'total_paid' => $totalPaid,
            'total_receipted' => $totalReceipted,
            'budget_utilization' => $totalPlanned > 0 ? round(($totalCommitted / $totalPlanned) * 100, 2) : 0,
            'payment_completion' => $totalScheduled > 0 ? round(($totalPaid / $totalScheduled) * 100, 2) : 0,
            'receipt_verification' => $totalPaid > 0 ? round(($totalReceipted / $totalPaid) * 100, 2) : 0,
        ];
    }

    /**
     * Get recent activity
     */
    private function getRecentActivity()
    {
        $recentApplications = \App\Models\Application::with(['student', 'scholarship'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentAwards = ApplicationAward::with(['application.student', 'application.scholarship'])
            ->orderBy('awarded_at', 'desc')
            ->limit(5)
            ->get();

        $recentDisbursements = Disbursement::with(['award.application.student'])
            ->where('status', 'paid')
            ->orderBy('paid_at', 'desc')
            ->limit(5)
            ->get();

        return [
            'recent_applications' => $recentApplications,
            'recent_awards' => $recentAwards,
            'recent_disbursements' => $recentDisbursements,
        ];
    }
} 