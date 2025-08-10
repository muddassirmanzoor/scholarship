<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ApplicationAward;
use Illuminate\Auth\Access\HandlesAuthorization;

class ApplicationAwardPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Both students and admins can view awards
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ApplicationAward $award): bool
    {
        // Admins can view all awards
        if ($user->role === 'admin') {
            return true;
        }

        // Students can only view their own awards
        return $user->id === $award->application->student_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Only admins can create awards
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ApplicationAward $award): bool
    {
        // Only admins can update awards
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ApplicationAward $award): bool
    {
        // Only admins can delete awards
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can manage disbursements for the award.
     */
    public function manageDisbursements(User $user, ApplicationAward $award): bool
    {
        // Only admins can manage disbursements
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view financial details.
     */
    public function viewFinancialDetails(User $user, ApplicationAward $award): bool
    {
        // Admins can view all financial details
        if ($user->role === 'admin') {
            return true;
        }

        // Students can only view financial details for their own awards
        return $user->id === $award->application->student_id;
    }

    /**
     * Determine whether the user can create disbursement schedules.
     */
    public function createDisbursementSchedule(User $user, ApplicationAward $award): bool
    {
        // Only admins can create disbursement schedules
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view allocations.
     */
    public function viewAllocations(User $user, ApplicationAward $award): bool
    {
        // Admins can view all allocations
        if ($user->role === 'admin') {
            return true;
        }

        // Students can only view allocations for their own awards
        return $user->id === $award->application->student_id;
    }
} 