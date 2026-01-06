<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkHour extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'added_by',
        'work_date',
        'hours',
        'description',
        'status',
    ];

    protected $casts = [
        'work_date' => 'date',
        'hours' => 'decimal:2',
    ];

    /**
     * Get the user that owns the work hours
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who added these work hours
     */
    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    /**
     * Get comments for this work hour entry
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
