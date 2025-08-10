<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ReviewLog;
use App\Http\Resources\ReviewLogResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReviewLogController extends Controller
{
    /**
     * Display review logs for an application
     */
    public function index(Application $application): JsonResponse
    {
        // Check if user can view review logs for this application
        if (Auth::user()->role !== 'admin' && $application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $logs = $application->reviewLogs()->with('admin')->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => ReviewLogResource::collection($logs)
        ]);
    }

    /**
     * Display review logs for an application (alias for index)
     */
    public function applicationLogs(Application $application): JsonResponse
    {
        return $this->index($application);
    }

    /**
     * Store a new review log entry
     */
    public function store(Request $request, Application $application): JsonResponse
    {
        // Only admins can create review logs
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'action' => 'required|string|in:reviewed,approved,rejected,requested_changes',
            'comments' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $log = ReviewLog::create([
                'application_id' => $application->id,
                'admin_id' => Auth::id(),
                'action' => $request->action,
                'comments' => $request->comments,
            ]);

            // Update application status if action is approve/reject
            if (in_array($request->action, ['approved', 'rejected'])) {
                $application->update(['status' => $request->action]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Review log created successfully',
                'data' => new ReviewLogResource($log->load('admin'))
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error creating review log'
            ], 500);
        }
    }

    /**
     * Display the specified review log
     */
    public function show(ReviewLog $reviewLog): JsonResponse
    {
        // Check if user can view this review log
        if (Auth::user()->role !== 'admin' && $reviewLog->application->student_id !== Auth::id()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'data' => new ReviewLogResource($reviewLog->load('admin'))
        ]);
    }
} 