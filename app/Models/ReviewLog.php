<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReviewLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'admin_id',
        'action',
        'comments',
    ];

    /**
     * Get the application
     */
    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Get the admin
     */
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
