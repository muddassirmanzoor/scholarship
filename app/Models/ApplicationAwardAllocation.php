<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationAwardAllocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'award_id',
        'cost_category_id',
        'committed_amount',
    ];

    protected $casts = [
        'committed_amount' => 'decimal:2',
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
}
