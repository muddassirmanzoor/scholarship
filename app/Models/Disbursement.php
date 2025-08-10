<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disbursement extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id',
        'paid_amount',
        'idempotency_key',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'paid_amount' => 'decimal:2',
        'payment_date' => 'date',
    ];

    /**
     * Get the schedule
     */
    public function schedule()
    {
        return $this->belongsTo(DisbursementSchedule::class, 'schedule_id');
    }

    /**
     * Get receipts for this disbursement
     */
    public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }
}
