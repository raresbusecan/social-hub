<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityConfirmation extends Model
{
    protected $table = 'activity_confirmations';

    protected $fillable = [
        'activity_id',
        'user_id',
        'confirmation_status',
        'confirmed_at',
    ];

    protected $casts = [
        'confirmed_at' => 'datetime',
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}