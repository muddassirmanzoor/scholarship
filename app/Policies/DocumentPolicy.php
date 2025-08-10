<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Document;
use Illuminate\Auth\Access\HandlesAuthorization;

class DocumentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Both students and admins can view documents
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Document $document): bool
    {
        // Admins can view all documents
        if ($user->role === 'admin') {
            return true;
        }

        // Students can only view documents for their own applications
        return $user->id === $document->application->student_id;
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
    public function update(User $user, Document $document): bool
    {
        // Students can only update documents for their own applications
        if ($user->role === 'student') {
            return $user->id === $document->application->student_id;
        }

        // Admins can update any document
        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Document $document): bool
    {
        // Students can only delete documents for their own applications
        if ($user->role === 'student') {
            return $user->id === $document->application->student_id;
        }

        // Admins can delete any document
        return true;
    }

    /**
     * Determine whether the user can download the model.
     */
    public function download(User $user, Document $document): bool
    {
        // Admins can download all documents
        if ($user->role === 'admin') {
            return true;
        }

        // Students can only download documents for their own applications
        return $user->id === $document->application->student_id;
    }

    /**
     * Determine whether the user can verify the model.
     */
    public function verify(User $user, Document $document): bool
    {
        // Only admins can verify documents
        return $user->role === 'admin';
    }
} 