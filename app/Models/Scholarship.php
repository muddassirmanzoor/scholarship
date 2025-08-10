<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'max_amount',
        'deadline',
        'status',
    ];

    protected $casts = [
        'deadline' => 'date',
        'max_amount' => 'decimal:2',
    ];

    /**
     * Get applications for this scholarship
     */
    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Get budgets for this scholarship
     */
    public function budgets()
    {
        return $this->hasMany(ScholarshipBudget::class);
    }

    /**
     * Scope for active scholarships
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for scholarships with open deadlines
     */
    public function scopeOpen($query)
    {
        return $query->where('deadline', '>', now());
    }
}
