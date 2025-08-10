<?php

namespace App\Http\Controllers;

use App\Http\Requests\AwardRequest;
use App\Http\Resources\ApplicationAwardResource;
use App\Http\Resources\ApplicationAwardAllocationResource;
use App\Services\FinancialService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ApplicationAwardController extends Controller
{
    protected $financialService;

    public function __construct(FinancialService $financialService)
    {
        $this->financialService = $financialService;
    }

    /**
     * Display a listing of awards for the authenticated user
     */
    public function myAwards(): JsonResponse
    {
        $awards = \App\Models\ApplicationAward::whereHas('application', function ($query) {
            $query->where('student_id', auth()->id());
        })->with(['application.scholarship', 'allocations.category'])->get();

        return response()->json([
            'data' => ApplicationAwardResource::collection($awards)
        ]);
    }

    /**
     * Display the specified award
     */
    public function show($id): JsonResponse
    {
        $award = \App\Models\ApplicationAward::with([
            'application.student', 
            'application.scholarship', 
            'allocations.category',
            'disbursementSchedules'
        ])->findOrFail($id);

        // Check access control
        if (auth()->user()->role === 'student' && 
            $award->application->student_id !== auth()->id()) {
            return response()->json(['message' => 'Access denied'], 403);
        }

        return response()->json([
            'data' => new ApplicationAwardResource($award)
        ]);
    }

    /**
     * Create an award for an approved application (Admin only)
     */
    public function createAward(AwardRequest $request, $applicationId): JsonResponse
    {
        $this->authorize('createAward', \App\Models\Application::findOrFail($applicationId));

        try {
            $award = $this->financialService->createAward(
                $applicationId, 
                $request->validated()['allocations']
            );

            return response()->json([
                'message' => 'Award created successfully',
                'data' => new ApplicationAwardResource($award)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error creating award',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Display allocations for an award
     */
    public function allocations($awardId): JsonResponse
    {
        $award = \App\Models\ApplicationAward::with(['allocations.category'])->findOrFail($awardId);

        // Check access control
        if (auth()->user()->role === 'student' && 
            $award->application->student_id !== auth()->id()) {
            return response()->json(['message' => 'Access denied'], 403);
        }

        return response()->json([
            'data' => ApplicationAwardAllocationResource::collection($award->allocations)
        ]);
    }

    /**
     * Display disbursement schedules for an award
     */
    public function disbursementSchedules($awardId): JsonResponse
    {
        $award = \App\Models\ApplicationAward::with(['disbursementSchedules.category'])->findOrFail($awardId);

        // Check access control
        if (auth()->user()->role === 'student' && 
            $award->application->student_id !== auth()->id()) {
            return response()->json(['message' => 'Access denied'], 403);
        }

        return response()->json([
            'data' => $award->disbursementSchedules
        ]);
    }

    /**
     * Create disbursement schedule for an award (Admin only)
     */
    public function createDisbursementSchedule(Request $request, $awardId): JsonResponse
    {
        $this->authorize('createSchedule', \App\Models\Disbursement::class);

        $validated = $request->validate([
            'schedules' => 'required|array|min:1',
            'schedules.*.cost_category_id' => 'required|exists:cost_categories,id',
            'schedules.*.amount' => 'required|numeric|min:0.01',
            'schedules.*.scheduled_date' => 'required|date|after:today',
            'schedules.*.description' => 'nullable|string|max:255',
        ]);

        try {
            $schedules = $this->financialService->createDisbursementSchedule(
                $awardId, 
                $validated['schedules']
            );

            return response()->json([
                'message' => 'Disbursement schedules created successfully',
                'data' => $schedules
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error creating disbursement schedules',
                'error' => $e->getMessage()
            ], 422);
        }
    }
} 