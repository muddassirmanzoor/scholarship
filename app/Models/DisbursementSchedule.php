<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisbursementSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'award_id',
        'cost_category_id',
        'scheduled_amount',
        'scheduled_date',
        'status',
    ];

    protected $casts = [
        'scheduled_amount' => 'decimal:2',
        'scheduled_date' => 'date',
    ];

    /**
     * Get the award
     */
    public function award()
    {
        return $this->belongsTo(ApplicationAward::class, 'award_id');
    }

    /**
     * Get the cost category
     */
    public function costCategory()
    {
        return $this->belongsTo(CostCategory::class);
    }

    /**
     * Get disbursements for this schedule
     */
    public function disbursements()
    {
        return $this->hasMany(Disbursement::class, 'schedule_id');
    }

    /**
     * Get remaining scheduled amount
     */
    public function getRemainingScheduledAttribute()
    {
        $paidAmount = $this->disbursements()->sum('paid_amount');
        return $this->scheduled_amount - $paidAmount;
    }

    /**
     * Scope for pending schedules
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
