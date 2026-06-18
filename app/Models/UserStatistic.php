<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserStatistic extends Model
{
    protected $fillable = [
        'user_id',
        'total_points',
        'current_level',
        'activities_created',
        'activities_completed',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}