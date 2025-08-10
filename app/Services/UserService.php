<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class UserService
{
    /**
     * Create a new user
     */
    public function createUser(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Check if email already exists
            if (User::where('email', $data['email'])->exists()) {
                throw new \Exception('Email already exists.');
            }

            // Hash password
            $data['password'] = Hash::make($data['password']);
            
            // Set default values
            $data['status'] = $data['status'] ?? 'active';
            $data['role'] = $data['role'] ?? 'student';

            $user = User::create($data);

            return $user;
        });
    }

    /**
     * Update user profile
     */
    public function updateProfile(array $data)
    {
        return DB::transaction(function () use ($data) {
            $user = Auth::user();
            
            // Check if email is being changed and if it's unique
            if (isset($data['email']) && $data['email'] !== $user->email) {
                if (User::where('email', $data['email'])->where('id', '!=', $user->id)->exists()) {
                    throw new \Exception('Email already exists.');
                }
            }

            // Hash password if provided
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }

            $user->update($data);

            return $user;
        });
    }

    /**
     * Update user (admin only)
     */
    public function updateUser($userId, array $data)
    {
        return DB::transaction(function () use ($userId, $data) {
            $user = User::findOrFail($userId);
            
            // Check if email is being changed and if it's unique
            if (isset($data['email']) && $data['email'] !== $user->email) {
                if (User::where('email', $data['email'])->where('id', '!=', $userId)->exists()) {
                    throw new \Exception('Email already exists.');
                }
            }

            // Hash password if provided
            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }

            $user->update($data);

            return $user;
        });
    }

    /**
     * Delete user
     */
    public function deleteUser($userId)
    {
        return DB::transaction(function () use ($userId) {
            $user = User::findOrFail($userId);
            
            // Check if user has active applications
            if ($user->role === 'student' && $user->applications()->whereIn('status', ['pending', 'under_review', 'approved'])->exists()) {
                throw new \Exception('Cannot delete user with active applications.');
            }

            // Check if user is admin and has pending reviews
            if ($user->role === 'admin' && $user->reviewLogs()->where('status', 'pending')->exists()) {
                throw new \Exception('Cannot delete admin with pending reviews.');
            }

            return $user->delete();
        });
    }

    /**
     * Get users with filters
     */
    public function getUsers($filters = [])
    {
        $query = User::query();

        // Apply filters
        if (isset($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('email', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }

    /**
     * Get user statistics
     */
    public function getUserStatistics()
    {
        return [
            'total_users' => User::count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'active_users' => User::where('status', 'active')->count(),
            'inactive_users' => User::where('status', 'inactive')->count(),
        ];
    }

    /**
     * Change user status
     */
    public function changeUserStatus($userId, $status)
    {
        $user = User::findOrFail($userId);
        
        // Validate status
        if (!in_array($status, ['active', 'inactive'])) {
            throw new \Exception('Invalid status.');
        }

        // Check if user can be deactivated
        if ($status === 'inactive' && $user->role === 'student') {
            $activeApplications = $user->applications()->whereIn('status', ['pending', 'under_review', 'approved'])->count();
            if ($activeApplications > 0) {
                throw new \Exception('Cannot deactivate user with active applications.');
            }
        }

        $user->update(['status' => $status]);

        return $user;
    }
} 