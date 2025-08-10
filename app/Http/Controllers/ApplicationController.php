<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationRequest;
use App\Http\Requests\ReviewRequest;
use App\Http\Resources\ApplicationResource;
use App\Services\ApplicationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Application;

class ApplicationController extends Controller
{
    protected $applicationService;

    public function __construct(ApplicationService $applicationService)
    {
        $this->applicationService = $applicationService;
    }

    /**
     * Display a listing of applications
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'scholarship_id', 'student_id']);
        $applications = $this->applicationService->getAdminApplications($filters);

        return response()->json([
            'data' => ApplicationResource::collection($applications),
            'meta' => [
                'current_page' => $applications->currentPage(),
                'last_page' => $applications->lastPage(),
                'per_page' => $applications->perPage(),
                'total' => $applications->total(),
            ]
        ]);
    }

    /**
     * Display a listing of the authenticated user's applications
     */
    public function myApplications(Request $request): JsonResponse
    {
        $filters = $request->only(['status']);
        $applications = $this->applicationService->getStudentApplications($filters);

        return response()->json([
            'data' => ApplicationResource::collection($applications),
            'meta' => [
                'current_page' => $applications->currentPage(),
                'last_page' => $applications->lastPage(),
                'per_page' => $applications->perPage(),
                'total' => $applications->total(),
            ]
        ]);
    }

    /**
     * Display a listing of all applications (Admin only)
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'scholarship_id', 'student_id']);
        $applications = $this->applicationService->getAdminApplications($filters);

        return response()->json([
            'data' => ApplicationResource::collection($applications),
            'meta' => [
                'current_page' => $applications->currentPage(),
                'last_page' => $applications->lastPage(),
                'per_page' => $applications->perPage(),
                'total' => $applications->total(),
            ]
        ]);
    }

    /**
     * Display the specified application (Admin only)
     */
    public function adminShow(Application $application): JsonResponse
    {
        $this->authorize('view', $application);
        
        return response()->json([
            'data' => new ApplicationResource($application->load(['student', 'scholarship', 'documents']))
        ]);
    }

    /**
     * Review an application (Admin only)
     */
    public function review(ReviewRequest $request, Application $application): JsonResponse
    {
        $this->authorize('review', $application);
        
        try {
            $updatedApplication = $this->applicationService->reviewApplication(
                $application->id, 
                $request->validated()
            );

            return response()->json([
                'message' => 'Application reviewed successfully',
                'data' => new ApplicationResource($updatedApplication)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error reviewing application',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Store a newly created application
     */
    public function store(ApplicationRequest $request): JsonResponse
    {
        $this->authorize('create', Application::class);
        
        try {
            $application = $this->applicationService->createApplication($request->validated());

            return response()->json([
                'message' => 'Application submitted successfully',
                'data' => new ApplicationResource($application)
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error submitting application',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Display the specified application
     */
    public function show(Application $application): JsonResponse
    {
        $this->authorize('view', $application);
        
        return response()->json([
            'data' => new ApplicationResource($application->load(['scholarship', 'documents', 'reviewLogs']))
        ]);
    }

    /**
     * Update the specified application
     */
    public function update(ApplicationRequest $request, Application $application): JsonResponse
    {
        $this->authorize('update', $application);
        
        try {
            $updatedApplication = $this->applicationService->updateApplication(
                $application->id, 
                $request->validated()
            );

            return response()->json([
                'message' => 'Application updated successfully',
                'data' => new ApplicationResource($updatedApplication)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error updating application',
                'error' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Remove the specified application
     */
    public function destroy(Application $application): JsonResponse
    {
        $this->authorize('delete', $application);
        
        try {
            $this->applicationService->deleteApplication($application->id);

            return response()->json([
                'message' => 'Application deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error deleting application',
                'error' => $e->getMessage()
            ], 422);
        }
    }
} 