<?php

namespace App\Policies;

use App\Models\User;
use App\Models\CostCategory;
use Illuminate\Auth\Access\HandlesAuthorization;

class CostCategoryPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Both students and admins can view cost categories
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, CostCategory $costCategory): bool
    {
        return true; // Both students and admins can view cost categories
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, CostCategory $costCategory): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, CostCategory $costCategory): bool
    {
        // Check if cost category is being used in any budgets or allocations
        if ($costCategory->scholarshipBudgets()->count() > 0) {
            return false;
        }

        if ($costCategory->applicationAwardAllocations()->count() > 0) {
            return false;
        }

        if ($costCategory->disbursementSchedules()->count() > 0) {
            return false;
        }

        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can manage cost categories.
     */
    public function manage(User $user): bool
    {
        return $user->role === 'admin';
    }
} 