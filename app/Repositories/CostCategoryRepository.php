<?php

namespace App\Repositories;

use App\Models\CostCategory;

class CostCategoryRepository extends BaseRepository
{
    public function __construct(CostCategory $model)
    {
        parent::__construct($model);
    }

    /**
     * Get cost categories with filters
     */
    public function getCostCategories($filters = [])
    {
        $query = $this->model->query();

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

        if (isset($filters['has_budgets'])) {
            if ($filters['has_budgets']) {
                $query->whereHas('scholarshipBudgets');
            } else {
                $query->whereDoesntHave('scholarshipBudgets');
            }
        }

        if (isset($filters['has_allocations'])) {
            if ($filters['has_allocations']) {
                $query->whereHas('awardAllocations');
            } else {
                $query->whereDoesntHave('awardAllocations');
            }
        }

        return $query->orderBy('name')->paginate(15);
    }

    /**
     * Get active cost categories
     */
    public function getActiveCostCategories()
    {
        return $this->model->where('is_active', true)->orderBy('name')->get();
    }

    /**
     * Get cost categories by usage
     */
    public function getCostCategoriesByUsage($filters = [])
    {
        $query = $this->model->withCount(['scholarshipBudgets', 'awardAllocations']);

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['min_usage'])) {
            $query->having('scholarship_budgets_count', '>=', $filters['min_usage']);
        }

        if (isset($filters['max_usage'])) {
            $query->having('scholarship_budgets_count', '<=', $filters['max_usage']);
        }

        return $query->orderBy('scholarship_budgets_count', 'desc')->paginate(15);
    }

    /**
     * Get cost category statistics
     */
    public function getCostCategoryStatistics()
    {
        return [
            'total_categories' => $this->model->count(),
            'active_categories' => $this->model->where('is_active', true)->count(),
            'inactive_categories' => $this->model->where('is_active', false)->count(),
            'categories_with_budgets' => $this->model->whereHas('scholarshipBudgets')->count(),
            'categories_with_allocations' => $this->model->whereHas('awardAllocations')->count(),
            'categories_by_usage' => $this->model->withCount('scholarshipBudgets')
                ->orderBy('scholarship_budgets_count', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'usage_count' => $category->scholarship_budgets_count,
                    ];
                }),
        ];
    }

    /**
     * Search cost categories
     */
    public function searchCostCategories($searchTerm, $filters = [])
    {
        $query = $this->model->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', '%' . $searchTerm . '%')
              ->orWhere('description', 'like', '%' . $searchTerm . '%');
        });

        // Apply filters
        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        if (isset($filters['has_budgets'])) {
            if ($filters['has_budgets']) {
                $query->whereHas('scholarshipBudgets');
            } else {
                $query->whereDoesntHave('scholarshipBudgets');
            }
        }

        return $query->orderBy('name')->paginate(15);
    }

    /**
     * Get cost categories for budget creation
     */
    public function getCostCategoriesForBudget()
    {
        return $this->model->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get cost categories with budget summary
     */
    public function getCostCategoriesWithBudgetSummary($scholarshipId = null)
    {
        $query = $this->model->with(['scholarshipBudgets' => function ($q) use ($scholarshipId) {
            if ($scholarshipId) {
                $q->where('scholarship_id', $scholarshipId);
            }
        }]);

        if ($scholarshipId) {
            $query->whereHas('scholarshipBudgets', function ($q) use ($scholarshipId) {
                $q->where('scholarship_id', $scholarshipId);
            });
        }

        return $query->orderBy('name')->get();
    }

    /**
     * Get cost categories with allocation summary
     */
    public function getCostCategoriesWithAllocationSummary($awardId = null)
    {
        $query = $this->model->with(['awardAllocations' => function ($q) use ($awardId) {
            if ($awardId) {
                $q->where('award_id', $awardId);
            }
        }]);

        if ($awardId) {
            $query->whereHas('awardAllocations', function ($q) use ($awardId) {
                $q->where('award_id', $awardId);
            });
        }

        return $query->orderBy('name')->get();
    }
} 