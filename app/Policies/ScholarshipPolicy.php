<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Scholarship;
use Illuminate\Auth\Access\HandlesAuthorization;

class ScholarshipPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Both students and admins can view scholarships
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Scholarship $scholarship): bool
    {
        return true; // Both students and admins can view scholarship details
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
    public function update(User $user, Scholarship $scholarship): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Scholarship $scholarship): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can manage budgets for the model.
     */
    public function manageBudgets(User $user, Scholarship $scholarship): bool
    {
        return $user->role === 'admin';
    }
} 