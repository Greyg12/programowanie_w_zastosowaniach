<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'work_hour_id',
        'user_id',
        'comment',
    ];

    /**
     * Get the work hour that owns the comment
     */
    public function workHour()
    {
        return $this->belongsTo(WorkHour::class);
    }

    /**
     * Get the user that owns the comment
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
