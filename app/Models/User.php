<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne; 

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'bio', 'avatar', 'location', 'website', 'birthday', 'interests', 'cover_photo'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birthday' => 'date',
            'interests' => 'array',
        ];
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class, 'creator_id');
    }

    public function joinedActivities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class, 'activity_participants')
            ->withPivot('status')->withTimestamps();
    }

    public function groupsOwned(): HasMany
    {
        return $this->hasMany(Group::class, 'creator_id');
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_members')
            ->withPivot('role')->withTimestamps();
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function friendships(): HasMany
    {
        return $this->hasMany(Friendship::class, 'user_id');
    }

    /** Accepted friends (mutual) */
    public function friends()
    {
        $outgoing = Friendship::where('user_id', $this->id)->where('status', 'accepted')->pluck('friend_id');
        $incoming = Friendship::where('friend_id', $this->id)->where('status', 'accepted')->pluck('user_id');
        return User::whereIn('id', $outgoing->merge($incoming)->unique())->get();
    }

    public function isFriendsWith(User $other): bool
    {
        return Friendship::where(function ($q) use ($other) {
                $q->where('user_id', $this->id)->where('friend_id', $other->id);
            })->orWhere(function ($q) use ($other) {
                $q->where('user_id', $other->id)->where('friend_id', $this->id);
            })->where('status', 'accepted')->exists();
    }

    public function avatarUrl(): string
    {
        if ($this->avatar) return asset('storage/'.$this->avatar);
        $initials = urlencode(strtoupper(substr($this->name, 0, 1)));
        return "https://ui-avatars.com/api/?name={$initials}&background=1F2937&color=FCD34D&size=128";
    }

    public function age(): ?int
    {
        return $this->birthday ? $this->birthday->age : null;
    }

    public function coverUrl(): string
    {
        if ($this->cover_photo) return asset('storage/'.$this->cover_photo);
        return 'https://images.unsplash.com/photo-1519681393784-d120267933ba?w=1200&q=80';
    }
    public function photos(): HasMany
    {
        return $this->hasMany(ActivityPhoto::class);
    }

    public function statistics(): HasOne
    {
        return $this->hasOne(UserStatistic::class);
    }

    public function getOrCreateStatistics()
    {
        return $this->statistics()->firstOrCreate([]);
    }
}
