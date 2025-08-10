<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Receipt;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReceiptPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Both students and admins can view receipts
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Receipt $receipt): bool
    {
        // Admins can view all receipts
        if ($user->role === 'admin') {
            return true;
        }

        // Students can only view receipts for their own disbursements
        return $user->id === $receipt->disbursement->schedule->award->application->student_id;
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
    public function update(User $user, Receipt $receipt): bool
    {
        // Students can only update receipts for their own disbursements
        if ($user->role === 'student') {
            return $user->id === $receipt->disbursement->schedule->award->application->student_id;
        }

        // Admins can update any receipt
        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Receipt $receipt): bool
    {
        // Students can only delete receipts for their own disbursements
        if ($user->role === 'student') {
            return $user->id === $receipt->disbursement->schedule->award->application->student_id;
        }

        // Admins can delete any receipt
        return true;
    }

    /**
     * Determine whether the user can verify the model.
     */
    public function verify(User $user, Receipt $receipt): bool
    {
        // Only admins can verify receipts
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can download the model.
     */
    public function download(User $user, Receipt $receipt): bool
    {
        // Admins can download all receipts
        if ($user->role === 'admin') {
            return true;
        }

        // Students can only download receipts for their own disbursements
        return $user->id === $receipt->disbursement->schedule->award->application->student_id;
    }

    /**
     * Determine whether the user can reject the model.
     */
    public function reject(User $user, Receipt $receipt): bool
    {
        // Only admins can reject receipts
        return $user->role === 'admin';
    }
} 