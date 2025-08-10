<?php

namespace App\Http\Controllers;

use App\Models\CostCategory;
use App\Http\Resources\CostCategoryResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class CostCategoryController extends Controller
{
    /**
     * Display a listing of cost categories
     */
    public function index(Request $request): JsonResponse
    {
        $query = CostCategory::query();

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $categories = $query->paginate(15);

        return response()->json([
            'data' => CostCategoryResource::collection($categories),
            'meta' => [
                'current_page' => $categories->currentPage(),
                'last_page' => $categories->lastPage(),
                'per_page' => $categories->perPage(),
                'total' => $categories->total(),
            ]
        ]);
    }

    /**
     * Store a newly created cost category
     */
    public function store(Request $request): JsonResponse
    {
        // Only admins can create cost categories
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:cost_categories',
            'description' => 'required|string|max:1000',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $category = CostCategory::create($validator->validated());

        return response()->json([
            'message' => 'Cost category created successfully',
            'data' => new CostCategoryResource($category)
        ], 201);
    }

    /**
     * Display the specified cost category
     */
    public function show(CostCategory $costCategory): JsonResponse
    {
        return response()->json([
            'data' => new CostCategoryResource($costCategory)
        ]);
    }

    /**
     * Update the specified cost category
     */
    public function update(Request $request, CostCategory $costCategory): JsonResponse
    {
        // Only admins can update cost categories
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255|unique:cost_categories,name,' . $costCategory->id,
            'description' => 'sometimes|string|max:1000',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $costCategory->update($validator->validated());

        return response()->json([
            'message' => 'Cost category updated successfully',
            'data' => new CostCategoryResource($costCategory)
        ]);
    }

    /**
     * Remove the specified cost category
     */
    public function destroy(CostCategory $costCategory): JsonResponse
    {
        // Only admins can delete cost categories
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        // Check if category is being used
        if ($costCategory->scholarshipBudgets()->exists() || 
            $costCategory->awardAllocations()->exists() || 
            $costCategory->disbursementSchedules()->exists()) {
            return response()->json([
                'message' => 'Cannot delete cost category that is being used'
            ], 422);
        }

        $costCategory->delete();

        return response()->json([
            'message' => 'Cost category deleted successfully'
        ]);
    }
} 