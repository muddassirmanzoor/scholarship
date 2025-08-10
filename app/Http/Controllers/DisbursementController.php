<?php

namespace App\Http\Controllers;

use App\Models\ApplicationAward;
use App\Models\DisbursementSchedule;
use App\Models\Disbursement;
use App\Models\FinanceLog;
use App\Events\DisbursementPaid;
use App\Http\Resources\DisbursementResource;
use App\Http\Resources\DisbursementScheduleResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Event;

class DisbursementController extends Controller
{
    /**
     * Display a listing of disbursements
     */
    public function index(Request $request): JsonResponse
    {
        $query = Disbursement::with(['schedule.award.application.student', 'schedule.costCategory']);

        // Filter by status
        if ($request->has('status')) {
            $query->whereHas('schedule', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->where('payment_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('payment_date', '<=', $request->date_to);
        }

        // Filter by cost category
        if ($request->has('cost_category_id')) {
            $query->whereHas('schedule', function ($q) use ($request) {
                $q->where('cost_category_id', $request->cost_category_id);
            });
        }

        // Filter by student (if admin) or show only own disbursements (if student)
        if (Auth::user()->role === 'admin') {
            if ($request->has('student_id')) {
                $query->whereHas('schedule.award.application', function ($q) use ($request) {
                    $q->where('student_id', $request->student_id);
                });
            }
        } else {
            $query->whereHas('schedule.award.application', function ($q) {
                $q->where('student_id', Auth::id());
            });
        }

        $disbursements = $query->paginate(15);

        return response()->json([
            'data' => DisbursementResource::collection($disbursements),
            'meta' => [
                'current_page' => $disbursements->currentPage(),
                'last_page' => $disbursements->lastPage(),
                'per_page' => $disbursements->perPage(),
                'total' => $disbursements->total(),
            ]
        ]);
    }

    /**
     * Display a listing of all disbursements (Admin only)
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $query = Disbursement::with(['schedule.award.application.student', 'schedule.costCategory']);

        // Filter by status
        if ($request->has('status')) {
            $query->whereHas('schedule', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->where('payment_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('payment_date', '<=', $request->date_to);
        }

        // Filter by cost category
        if ($request->has('cost_category_id')) {
            $query->whereHas('schedule', function ($q) use ($request) {
                $q->where('cost_category_id', $request->cost_category_id);
            });
        }

        // Filter by student
        if ($request->has('student_id')) {
            $query->whereHas('schedule.award.application', function ($q) use ($request) {
                $q->where('student_id', $request->student_id);
            });
        }

        $disbursements = $query->paginate(15);

        return response()->json([
            'data' => DisbursementResource::collection($disbursements),
            'meta' => [
                'current_page' => $disbursements->currentPage(),
                'last_page' => $disbursements->lastPage(),
                'per_page' => $disbursements->perPage(),
                'total' => $disbursements->total(),
            ]
        ]);
    }

    /**
     * Display disbursements for a specific award
     */
    public function awardDisbursements(ApplicationAward $award): JsonResponse
    {
        // Check if user can view this award's disbursements
        if (Auth::user()->role !== 'admin' && $award->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $schedules = $award->disbursementSchedules()
            ->with(['costCategory', 'disbursements'])
            ->get();

        return response()->json([
            'data' => DisbursementScheduleResource::collection($schedules)
        ]);
    }

    /**
     * Create disbursement schedule for an award
     */
    public function createSchedule(Request $request, ApplicationAward $award): JsonResponse
    {
        // Only admins can create disbursement schedules
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'schedules' => 'required|array|min:1',
            'schedules.*.cost_category_id' => 'required|exists:cost_categories,id',
            'schedules.*.scheduled_amount' => 'required|numeric|min:0.01',
            'schedules.*.scheduled_date' => 'required|date|after:today',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $createdSchedules = [];

            foreach ($request->schedules as $scheduleData) {
                // Check if allocation exists for this category
                $allocation = $award->allocations()
                    ->where('cost_category_id', $scheduleData['cost_category_id'])
                    ->first();

                if (!$allocation) {
                    return response()->json([
                        'message' => 'No allocation found for cost category ID: ' . $scheduleData['cost_category_id']
                    ], 422);
                }

                // Check if amount doesn't exceed committed amount
                if ($scheduleData['scheduled_amount'] > $allocation->committed_amount) {
                    return response()->json([
                        'message' => 'Scheduled amount exceeds committed amount for category ID: ' . $scheduleData['cost_category_id']
                    ], 422);
                }

                // Check if schedule already exists
                $existingSchedule = $award->disbursementSchedules()
                    ->where('cost_category_id', $scheduleData['cost_category_id'])
                    ->first();

                if ($existingSchedule) {
                    return response()->json([
                        'message' => 'Schedule already exists for cost category ID: ' . $scheduleData['cost_category_id']
                    ], 422);
                }

                $schedule = DisbursementSchedule::create([
                    'award_id' => $award->id,
                    'cost_category_id' => $scheduleData['cost_category_id'],
                    'scheduled_amount' => $scheduleData['scheduled_amount'],
                    'scheduled_date' => $scheduleData['scheduled_date'],
                    'status' => 'pending',
                ]);

                $createdSchedules[] = new DisbursementScheduleResource($schedule);
            }

            DB::commit();

            return response()->json([
                'message' => 'Disbursement schedules created successfully',
                'data' => $createdSchedules
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating disbursement schedules: ' . $e->getMessage());

            return response()->json([
                'message' => 'Error creating disbursement schedules'
            ], 500);
        }
    }

    /**
     * Mark disbursement as paid (idempotent)
     */
    public function markAsPaid(Request $request, DisbursementSchedule $schedule): JsonResponse
    {
        // Only admins can mark disbursements as paid
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'paid_amount' => 'required|numeric|min:0.01',
            'idempotency_key' => 'required|string|max:255',
            'payment_date' => 'sometimes|date',
            'notes' => 'sometimes|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if disbursement already exists with this idempotency key
        $existingDisbursement = Disbursement::where('idempotency_key', $request->idempotency_key)->first();
        if ($existingDisbursement) {
            return response()->json([
                'message' => 'Disbursement already processed with this idempotency key',
                'data' => new DisbursementResource($existingDisbursement)
            ]);
        }

        // Validate amount constraints
        if ($request->paid_amount > $schedule->remaining_scheduled) {
            return response()->json([
                'message' => 'Paid amount exceeds remaining scheduled amount'
            ], 422);
        }

        try {
            DB::beginTransaction();

            $disbursement = Disbursement::create([
                'schedule_id' => $schedule->id,
                'paid_amount' => $request->paid_amount,
                'idempotency_key' => $request->idempotency_key,
                'payment_date' => $request->payment_date ?? now(),
                'notes' => $request->notes,
            ]);

            // Update schedule status if fully paid
            if ($disbursement->paid_amount >= $schedule->scheduled_amount) {
                $schedule->update(['status' => 'paid']);
            }

            // Log financial transaction
            FinanceLog::create([
                'entity_type' => 'disbursement',
                'entity_id' => $disbursement->id,
                'action' => 'payment_processed',
                'amount' => $disbursement->paid_amount,
                'metadata' => [
                    'schedule_id' => $schedule->id,
                    'award_id' => $schedule->award_id,
                    'cost_category_id' => $schedule->cost_category_id,
                    'idempotency_key' => $request->idempotency_key,
                ],
                'user_id' => Auth::id(),
            ]);

            // Dispatch disbursement paid event
            Event::dispatch(new DisbursementPaid($disbursement));

            DB::commit();

            return response()->json([
                'message' => 'Disbursement marked as paid successfully',
                'data' => new DisbursementResource($disbursement)
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error marking disbursement as paid: ' . $e->getMessage());

            return response()->json([
                'message' => 'Error processing payment'
            ], 500);
        }
    }

    /**
     * Display the specified disbursement
     */
    public function show(Disbursement $disbursement): JsonResponse
    {
        // Check if user can view this disbursement
        if (Auth::user()->role !== 'admin' && $disbursement->schedule->award->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'data' => new DisbursementResource($disbursement->load(['schedule.award.application.student', 'schedule.costCategory']))
        ]);
    }

    /**
     * Display disbursement schedules for an award
     */
    public function schedules(ApplicationAward $award): JsonResponse
    {
        // Check if user can view this award's schedules
        if (Auth::user()->role !== 'admin' && $award->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $schedules = $award->disbursementSchedules()->with(['costCategory', 'disbursements'])->get();

        return response()->json([
            'data' => DisbursementScheduleResource::collection($schedules)
        ]);
    }
} 