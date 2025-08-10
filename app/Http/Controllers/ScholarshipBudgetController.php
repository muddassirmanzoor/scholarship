<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\ScholarshipBudget;
use App\Models\CostCategory;
use App\Http\Resources\ScholarshipBudgetResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ScholarshipBudgetController extends Controller
{
    /**
     * Display budgets for a scholarship
     */
    public function index(Scholarship $scholarship): JsonResponse
    {
        $budgets = $scholarship->budgets()->with('costCategory')->get();

        return response()->json([
            'data' => ScholarshipBudgetResource::collection($budgets)
        ]);
    }

    /**
     * Set budgets for a scholarship
     */
    public function store(Request $request, Scholarship $scholarship): JsonResponse
    {
        // Only admins can set budgets
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'budgets' => 'required|array|min:1',
            'budgets.*.cost_category_id' => 'required|exists:cost_categories,id',
            'budgets.*.planned_amount' => 'required|numeric|min:0.01',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $createdBudgets = [];

            foreach ($request->budgets as $budgetData) {
                // Check if budget already exists for this category
                $existingBudget = $scholarship->budgets()
                    ->where('cost_category_id', $budgetData['cost_category_id'])
                    ->first();

                if ($existingBudget) {
                    return response()->json([
                        'message' => 'Budget already exists for cost category ID: ' . $budgetData['cost_category_id']
                    ], 422);
                }

                // Validate total budget doesn't exceed scholarship max amount
                $totalPlanned = $scholarship->budgets()->sum('planned_amount') + $budgetData['planned_amount'];
                if ($totalPlanned > $scholarship->max_amount) {
                    return response()->json([
                        'message' => 'Total planned budget exceeds scholarship maximum amount'
                    ], 422);
                }

                $budget = ScholarshipBudget::create([
                    'scholarship_id' => $scholarship->id,
                    'cost_category_id' => $budgetData['cost_category_id'],
                    'planned_amount' => $budgetData['planned_amount'],
                    'committed_amount' => 0,
                ]);

                $createdBudgets[] = new ScholarshipBudgetResource($budget->load('costCategory'));
            }

            DB::commit();

            return response()->json([
                'message' => 'Budgets set successfully',
                'data' => $createdBudgets
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error setting budgets: ' . $e->getMessage());

            return response()->json([
                'message' => 'Error setting budgets'
            ], 500);
        }
    }

    /**
     * Update a specific budget
     */
    public function update(Request $request, ScholarshipBudget $budget): JsonResponse
    {
        // Only admins can update budgets
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'planned_amount' => 'required|numeric|min:0.01',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Check if new amount is less than committed amount
        if ($request->planned_amount < $budget->committed_amount) {
            return response()->json([
                'message' => 'Planned amount cannot be less than committed amount'
            ], 422);
        }

        // Validate total budget doesn't exceed scholarship max amount
        $scholarship = $budget->scholarship;
        $otherBudgetsTotal = $scholarship->budgets()
            ->where('id', '!=', $budget->id)
            ->sum('planned_amount');
        
        if (($otherBudgetsTotal + $request->planned_amount) > $scholarship->max_amount) {
            return response()->json([
                'message' => 'Total planned budget would exceed scholarship maximum amount'
            ], 422);
        }

        $budget->update([
            'planned_amount' => $request->planned_amount
        ]);

        return response()->json([
            'message' => 'Budget updated successfully',
            'data' => new ScholarshipBudgetResource($budget->load('costCategory'))
        ]);
    }

    /**
     * Remove a budget
     */
    public function destroy(ScholarshipBudget $budget): JsonResponse
    {
        // Only admins can delete budgets
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        // Check if budget has commitments
        if ($budget->committed_amount > 0) {
            return response()->json([
                'message' => 'Cannot delete budget with existing commitments'
            ], 422);
        }

        $budget->delete();

        return response()->json([
            'message' => 'Budget deleted successfully'
        ]);
    }

    /**
     * Get budget summary for a scholarship
     */
    public function summary(Scholarship $scholarship): JsonResponse
    {
        $budgets = $scholarship->budgets()->with('costCategory')->get();
        
        $summary = [
            'total_planned' => $budgets->sum('planned_amount'),
            'total_committed' => $budgets->sum('committed_amount'),
            'total_remaining' => $budgets->sum('planned_amount') - $budgets->sum('committed_amount'),
            'budgets' => ScholarshipBudgetResource::collection($budgets),
        ];

        return response()->json([
            'data' => $summary
        ]);
    }
} 