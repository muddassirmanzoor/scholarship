<?php

namespace App\Http\Controllers;

use App\Http\Resources\ScholarshipResource;
use App\Services\ScholarshipService;
use App\Http\Requests\ScholarshipRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    protected $scholarshipService;

    public function __construct(ScholarshipService $scholarshipService)
    {
        $this->scholarshipService = $scholarshipService;
    }

    /**
     * Display a listing of active scholarships
     */
    public function index(): JsonResponse
    {
        $scholarships = $this->scholarshipService->getActiveScholarships();

        return response()->json([
            'data' => ScholarshipResource::collection($scholarships),
            'meta' => [
                'current_page' => 1,
                'last_page' => 1,
                'per_page' => $scholarships->count(),
                'total' => $scholarships->count(),
            ]
        ]);
    }

    /**
     * Display the specified scholarship
     */
    public function show($id): JsonResponse
    {
        $scholarship = $this->scholarshipService->getScholarshipWithBudget($id);

        if (!$scholarship) {
            return response()->json([
                'message' => 'Scholarship not found'
            ], 404);
        }

        return response()->json([
            'data' => new ScholarshipResource($scholarship)
        ]);
    }

    /**
     * Store a newly created scholarship (Admin only)
     */
    public function store(ScholarshipRequest $request): JsonResponse
    {
        $this->authorize('create', \App\Models\Scholarship::class);

        $validated = $request->validated();

        try {
            $scholarship = $this->scholarshipService->createScholarship($validated);

            return response()->json([
                'message' => 'Scholarship created successfully',
                'data' => new ScholarshipResource($scholarship)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error creating scholarship',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Update the specified scholarship (Admin only)
     */
    public function update(ScholarshipRequest $request, $id): JsonResponse
    {
        $this->authorize('update', \App\Models\Scholarship::findOrFail($id));

        $validated = $request->validated();

        try {
            $scholarship = $this->scholarshipService->updateScholarship($id, $validated);

            return response()->json([
                'message' => 'Scholarship updated successfully',
                'data' => new ScholarshipResource($scholarship)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error updating scholarship',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Remove the specified scholarship (Admin only)
     */
    public function destroy($id): JsonResponse
    {
        $this->authorize('delete', \App\Models\Scholarship::findOrFail($id));

        try {
            $this->scholarshipService->deleteScholarship($id);

            return response()->json([
                'message' => 'Scholarship deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error deleting scholarship',
                'error' => $e->getMessage()
            ], 422);
        }
    }
} 