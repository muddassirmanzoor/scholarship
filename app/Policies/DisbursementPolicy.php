<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Disbursement;
use Illuminate\Auth\Access\HandlesAuthorization;

class DisbursementPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Both students and admins can view disbursements
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Disbursement $disbursement): bool
    {
        // Admins can view all disbursements
        if ($user->role === 'admin') {
            return true;
        }

        // Students can only view disbursements for their own awards
        return $disbursement->award->application->student_id === $user->id;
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
    public function update(User $user, Disbursement $disbursement): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Disbursement $disbursement): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can mark disbursement as paid.
     */
    public function markAsPaid(User $user, Disbursement $disbursement): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can create disbursement schedules.
     */
    public function createSchedule(User $user): bool
    {
        return $user->role === 'admin';
    }
} 