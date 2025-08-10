<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'scholarship_id',
        'status',
        'motivation',
        'requested_amount',
    ];

    protected $casts = [
        'requested_amount' => 'decimal:2',
    ];

    /**
     * Get the student
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Get the scholarship
     */
    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }

    /**
     * Get documents for this application
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Get review logs for this application
     */
    public function reviewLogs()
    {
        return $this->hasMany(ReviewLog::class);
    }

    /**
     * Get the award for this application
     */
    public function award()
    {
        return $this->hasOne(ApplicationAward::class);
    }

    /**
     * Scope for pending applications
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for approved applications
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope for rejected applications
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
