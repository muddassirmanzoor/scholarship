<?php

namespace App\Services;

use App\Models\CostCategory;
use Illuminate\Support\Facades\DB;

class CostCategoryService
{
    /**
     * Create a new cost category
     */
    public function createCostCategory(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Check if category name already exists
            if (CostCategory::where('name', $data['name'])->exists()) {
                throw new \Exception('Cost category name already exists.');
            }

            $category = CostCategory::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'is_active' => $data['is_active'] ?? true,
            ]);

            return $category;
        });
    }

    /**
     * Update a cost category
     */
    public function updateCostCategory($categoryId, array $data)
    {
        return DB::transaction(function () use ($categoryId, $data) {
            $category = CostCategory::findOrFail($categoryId);
            
            // Check if name is being changed and if it's unique
            if (isset($data['name']) && $data['name'] !== $category->name) {
                if (CostCategory::where('name', $data['name'])->where('id', '!=', $categoryId)->exists()) {
                    throw new \Exception('Cost category name already exists.');
                }
            }

            $category->update($data);

            return $category;
        });
    }

    /**
     * Delete a cost category
     */
    public function deleteCostCategory($categoryId)
    {
        return DB::transaction(function () use ($categoryId) {
            $category = CostCategory::findOrFail($categoryId);
            
            // Check if category is being used in budgets
            if ($category->scholarshipBudgets()->exists()) {
                throw new \Exception('Cannot delete cost category that is being used in scholarship budgets.');
            }

            // Check if category is being used in award allocations
            if ($category->awardAllocations()->exists()) {
                throw new \Exception('Cannot delete cost category that is being used in award allocations.');
            }

            return $category->delete();
        });
    }

    /**
     * Get cost categories with filters
     */
    public function getCostCategories($filters = [])
    {
        $query = CostCategory::query();

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('name')->paginate(15);
    }

    /**
     * Get active cost categories
     */
    public function getActiveCostCategories()
    {
        return CostCategory::where('is_active', true)->orderBy('name')->get();
    }

    /**
     * Toggle cost category status
     */
    public function toggleCostCategoryStatus($categoryId)
    {
        $category = CostCategory::findOrFail($categoryId);
        
        // Check if category can be deactivated
        if (!$category->is_active && $category->scholarshipBudgets()->exists()) {
            throw new \Exception('Cannot deactivate cost category that is being used in scholarship budgets.');
        }

        $category->update(['is_active' => !$category->is_active]);

        return $category;
    }

    /**
     * Get cost category statistics
     */
    public function getCostCategoryStatistics()
    {
        return [
            'total_categories' => CostCategory::count(),
            'active_categories' => CostCategory::where('is_active', true)->count(),
            'inactive_categories' => CostCategory::where('is_active', false)->count(),
            'categories_with_budgets' => CostCategory::whereHas('scholarshipBudgets')->count(),
            'categories_with_allocations' => CostCategory::whereHas('awardAllocations')->count(),
        ];
    }
} 