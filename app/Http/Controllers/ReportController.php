<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\ApplicationAward;
use App\Models\Disbursement;
use App\Models\Receipt;
use App\Models\CostCategory;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Get scholarship-level financial report
     */
    public function scholarshipReport(Scholarship $scholarship): JsonResponse
    {
        // Only admins can view reports
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $budgets = $scholarship->budgets()->with('costCategory')->get();
        
        $report = [
            'scholarship' => [
                'id' => $scholarship->id,
                'title' => $scholarship->title,
                'max_amount' => $scholarship->max_amount,
                'status' => $scholarship->status,
            ],
            'budget_summary' => [
                'total_planned' => $budgets->sum('planned_amount'),
                'total_committed' => $budgets->sum('committed_amount'),
                'total_remaining' => $budgets->sum('planned_amount') - $budgets->sum('committed_amount'),
            ],
            'awards_summary' => [
                'total_awards' => $scholarship->applications()->whereHas('award')->count(),
                'total_awarded_amount' => $scholarship->applications()->whereHas('award')->with('award')->get()->sum('award.total_amount'),
            ],
            'disbursements_summary' => [
                'total_scheduled' => $scholarship->applications()->whereHas('award.disbursementSchedules')->with('award.disbursementSchedules')->get()->sum(function($app) {
                    return $app->award->disbursementSchedules->sum('scheduled_amount');
                }),
                'total_paid' => $scholarship->applications()->whereHas('award.disbursementSchedules.disbursements')->with('award.disbursementSchedules.disbursements')->get()->sum(function($app) {
                    return $app->award->disbursementSchedules->sum(function($schedule) {
                        return $schedule->disbursements->sum('paid_amount');
                    });
                }),
            ],
            'receipts_summary' => [
                'total_uploaded' => $scholarship->applications()->whereHas('award.disbursementSchedules.disbursements.receipts')->count(),
                'total_verified' => $scholarship->applications()->whereHas('award.disbursementSchedules.disbursements.receipts', function($q) {
                    $q->where('verification_status', 'verified');
                })->count(),
            ],
            'budgets_by_category' => $budgets->map(function($budget) {
                return [
                    'category' => $budget->costCategory->name,
                    'planned_amount' => $budget->planned_amount,
                    'committed_amount' => $budget->committed_amount,
                    'remaining_budget' => $budget->planned_amount - $budget->committed_amount,
                ];
            }),
        ];

        return response()->json([
            'data' => $report
        ]);
    }

    /**
     * Get award-level financial report
     */
    public function awardReport(ApplicationAward $award): JsonResponse
    {
        // Check if user can view this award's report
        if (Auth::user()->role !== 'admin' && $award->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $allocations = $award->allocations()->with('costCategory')->get();
        $schedules = $award->disbursementSchedules()->with(['costCategory', 'disbursements'])->get();

        $report = [
            'award' => [
                'id' => $award->id,
                'total_amount' => $award->total_amount,
                'status' => $award->status,
                'award_date' => $award->award_date,
            ],
            'student' => [
                'id' => $award->application->student->id,
                'name' => $award->application->student->name,
                'email' => $award->application->student->email,
            ],
            'scholarship' => [
                'id' => $award->application->scholarship->id,
                'title' => $award->application->scholarship->title,
            ],
            'allocations_summary' => [
                'total_committed' => $allocations->sum('committed_amount'),
                'categories' => $allocations->map(function($allocation) {
                    return [
                        'category' => $allocation->costCategory->name,
                        'committed_amount' => $allocation->committed_amount,
                    ];
                }),
            ],
            'disbursements_summary' => [
                'total_scheduled' => $schedules->sum('scheduled_amount'),
                'total_paid' => $schedules->sum(function($schedule) {
                    return $schedule->disbursements->sum('paid_amount');
                }),
                'schedules_by_category' => $schedules->map(function($schedule) {
                    return [
                        'category' => $schedule->costCategory->name,
                        'scheduled_amount' => $schedule->scheduled_amount,
                        'paid_amount' => $schedule->disbursements->sum('paid_amount'),
                        'remaining' => $schedule->scheduled_amount - $schedule->disbursements->sum('paid_amount'),
                        'status' => $schedule->status,
                    ];
                }),
            ],
            'receipts_summary' => [
                'total_uploaded' => $award->disbursementSchedules()->whereHas('disbursements.receipts')->count(),
                'total_verified' => $award->disbursementSchedules()->whereHas('disbursements.receipts', function($q) {
                    $q->where('verification_status', 'verified');
                })->count(),
            ],
        ];

        return response()->json([
            'data' => $report
        ]);
    }

    /**
     * Get system-wide financial summary
     */
    public function systemSummary(): JsonResponse
    {
        // Only admins can view system reports
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $summary = [
            'scholarships' => [
                'total' => Scholarship::count(),
                'active' => Scholarship::where('status', 'active')->count(),
                'total_max_amount' => Scholarship::sum('max_amount'),
            ],
            'applications' => [
                'total' => DB::table('applications')->count(),
                'pending' => DB::table('applications')->where('status', 'pending')->count(),
                'approved' => DB::table('applications')->where('status', 'approved')->count(),
                'rejected' => DB::table('applications')->where('status', 'rejected')->count(),
            ],
            'awards' => [
                'total' => ApplicationAward::count(),
                'total_amount' => ApplicationAward::sum('total_amount'),
                'active' => ApplicationAward::where('status', 'active')->count(),
            ],
            'disbursements' => [
                'total_scheduled' => DB::table('disbursement_schedules')->sum('scheduled_amount'),
                'total_paid' => Disbursement::sum('paid_amount'),
            ],
            'receipts' => [
                'total_uploaded' => Receipt::count(),
                'verified' => Receipt::where('verification_status', 'verified')->count(),
                'pending' => Receipt::where('verification_status', 'pending')->count(),
                'rejected' => Receipt::where('verification_status', 'rejected')->count(),
            ],
            'cost_categories' => [
                'total' => CostCategory::count(),
                'active' => CostCategory::where('is_active', true)->count(),
            ],
        ];

        return response()->json([
            'data' => $summary
        ]);
    }

    /**
     * Get disbursement tracking report
     */
    public function disbursementTracking(Request $request): JsonResponse
    {
        // Only admins can view disbursement reports
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $query = Disbursement::with(['schedule.award.application.student', 'schedule.costCategory']);

        // Apply filters
        if ($request->has('status')) {
            $query->whereHas('schedule', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        if ($request->has('date_from')) {
            $query->where('payment_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('payment_date', '<=', $request->date_to);
        }

        if ($request->has('cost_category_id')) {
            $query->whereHas('schedule', function ($q) use ($request) {
                $q->where('cost_category_id', $request->cost_category_id);
            });
        }

        $disbursements = $query->paginate(20);

        $summary = [
            'total_paid' => $query->sum('paid_amount'),
            'total_count' => $query->count(),
            'by_category' => $query->get()->groupBy('schedule.cost_category.name')->map(function($group) {
                return [
                    'count' => $group->count(),
                    'total_amount' => $group->sum('paid_amount'),
                ];
            }),
        ];

        return response()->json([
            'data' => [
                'summary' => $summary,
                'disbursements' => $disbursements,
            ]
        ]);
    }
} 