<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Application;
use Illuminate\Auth\Access\HandlesAuthorization;

class ApplicationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Both students and admins can view applications
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Application $application): bool
    {
        // Admins can view all applications
        if ($user->role === 'admin') {
            return true;
        }

        // Students can only view their own applications
        return $user->id === $application->student_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'student';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Application $application): bool
    {
        // Students can only update their own pending applications
        if ($user->role === 'student') {
            return $user->id === $application->student_id && 
                   in_array($application->status, ['pending', 'draft']);
        }

        // Admins can update any application
        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Application $application): bool
    {
        // Only admins can delete applications
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can review the model.
     */
    public function review(User $user, Application $application): bool
    {
        // Only admins can review applications
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can create awards for the model.
     */
    public function createAward(User $user, Application $application): bool
    {
        // Only admins can create awards
        return $user->role === 'admin';
    }
} 