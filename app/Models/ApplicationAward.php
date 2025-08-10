<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationAward extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'total_amount',
        'status',
        'award_date',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'award_date' => 'date',
    ];

    /**
     * Get the application
     */
    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Get allocations for this award
     */
    public function allocations()
    {
        return $this->hasMany(ApplicationAwardAllocation::class, 'award_id');
    }

    /**
     * Get disbursement schedules for this award
     */
    public function disbursementSchedules()
    {
        return $this->hasMany(DisbursementSchedule::class, 'award_id');
    }

    /**
     * Scope for active awards
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
