<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends BaseRepository
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * Get users with filters
     */
    public function getUsers($filters = [])
    {
        $query = $this->model->query();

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

        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }

    /**
     * Get users by role
     */
    public function getUsersByRole($role, $filters = [])
    {
        $query = $this->model->where('role', $role);

        // Apply filters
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
     * Get active users
     */
    public function getActiveUsers($filters = [])
    {
        $query = $this->model->where('status', 'active');

        // Apply filters
        if (isset($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('email', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('name')->get();
    }

    /**
     * Get user by email
     */
    public function getUserByEmail($email)
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Get user statistics
     */
    public function getUserStatistics()
    {
        return [
            'total_users' => $this->model->count(),
            'total_students' => $this->model->where('role', 'student')->count(),
            'total_admins' => $this->model->where('role', 'admin')->count(),
            'active_users' => $this->model->where('status', 'active')->count(),
            'inactive_users' => $this->model->where('status', 'inactive')->count(),
            'users_by_month' => $this->model->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, COUNT(*) as count')
                ->groupBy('month')
                ->orderBy('month', 'desc')
                ->limit(12)
                ->pluck('count', 'month')
                ->toArray(),
        ];
    }

    /**
     * Search users
     */
    public function searchUsers($searchTerm, $filters = [])
    {
        $query = $this->model->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', '%' . $searchTerm . '%')
              ->orWhere('email', 'like', '%' . $searchTerm . '%');
        });

        // Apply filters
        if (isset($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }

    /**
     * Get users with applications
     */
    public function getUsersWithApplications($filters = [])
    {
        $query = $this->model->with(['applications.scholarship']);

        // Apply filters
        if (isset($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['has_applications'])) {
            if ($filters['has_applications']) {
                $query->whereHas('applications');
            } else {
                $query->whereDoesntHave('applications');
            }
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }

    /**
     * Get users with awards
     */
    public function getUsersWithAwards($filters = [])
    {
        $query = $this->model->with(['applications.award']);

        // Apply filters
        if (isset($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['has_awards'])) {
            if ($filters['has_awards']) {
                $query->whereHas('applications.award');
            } else {
                $query->whereDoesntHave('applications.award');
            }
        }

        return $query->orderBy('created_at', 'desc')->paginate(15);
    }
} 