<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CostCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get scholarship budgets for this category
     */
    public function scholarshipBudgets()
    {
        return $this->hasMany(ScholarshipBudget::class);
    }

    /**
     * Get award allocations for this category
     */
    public function awardAllocations()
    {
        return $this->hasMany(ApplicationAwardAllocation::class);
    }

    /**
     * Get disbursement schedules for this category
     */
    public function disbursementSchedules()
    {
        return $this->hasMany(DisbursementSchedule::class);
    }
}
