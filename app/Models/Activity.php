<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'creator_id', 'category_id', 'title', 'description',
        'location', 'max_participants', 'starts_at', 'ends_at', 'status', 'confirmation_deadline'
    ];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'activity_participants')
            ->withPivot('status')->withTimestamps();
    }

    public function confirmations(): HasMany
    {
        return $this->hasMany(ActivityConfirmation::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ActivityComment::class)->latest();
    }

    public function approvedParticipants(): BelongsToMany
    {
        return $this->participants()->wherePivot('status', 'approved');
    }

    public function spotsLeft(): int
    {
        return max(0, $this->max_participants - $this->approvedParticipants()->count());
    }

    public function isAdmin(User $user): bool
    {
        return $this->creator_id === $user->id;
    }

    public function hasJoined(User $user): bool
    {
        return $this->participants()->where('user_id', $user->id)->exists();
    }
}
