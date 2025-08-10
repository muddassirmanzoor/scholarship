<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScholarshipBudget extends Model
{
    use HasFactory;

    protected $fillable = [
        'scholarship_id',
        'cost_category_id',
        'planned_amount',
        'committed_amount',
    ];

    protected $casts = [
        'planned_amount' => 'decimal:2',
        'committed_amount' => 'decimal:2',
    ];

    /**
     * Get the scholarship
     */
    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }

    /**
     * Get the cost category
     */
    public function costCategory()
    {
        return $this->belongsTo(CostCategory::class);
    }

    /**
     * Get remaining planned amount
     */
    public function getRemainingPlannedAttribute()
    {
        return $this->planned_amount - $this->committed_amount;
    }
}
