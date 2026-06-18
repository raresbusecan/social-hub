<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\User;
use App\Models\ActivityConfirmation;
use Illuminate\Validation\ValidationException;

class ActivityService
{
    /**
     * Join an activity.
     *
     * @param Activity $activity
     * @param User $user
     * @throws ValidationException
     */
    public static function join(Activity $activity, User $user): void
    {
        // 1. Verifică dacă utilizatorul a aderat deja
        if ($activity->hasJoined($user)) {
            throw ValidationException::withMessages([
                'join' => 'Te-ai alăturat deja acestei activități.'
            ]);
        }

        // 2. Verifică dacă mai sunt locuri libere
        if ($activity->spotsLeft() <= 0) {
            throw ValidationException::withMessages([
                'join' => 'Această activitate este completă.'
            ]);
        }

        // 3. Verifică limita de înscriere (cu maxim 2 ore înainte de începere)
        if ($activity->starts_at && now()->isAfter($activity->starts_at->copy()->subHours(2))) {
            throw ValidationException::withMessages([
                'join' => 'Înscrierile s-au închis (termenul limită a fost cu 2 ore înainte de start).'
            ]);
        }

        // 4. Adaugă utilizatorul ca participant aprobat
        $activity->participants()->attach($user->id, ['status' => 'approved']);

        // 5. Creează o confirmare în starea pending
        ActivityConfirmation::firstOrCreate(
            ['activity_id' => $activity->id, 'user_id' => $user->id],
            ['confirmation_status' => 'pending']
        );

        // 6. Dacă s-a completat cu participanți, trece în statusul Active
        // Reîncărcăm relația pentru a recalcula corect spotsLeft
        $activity->load('participants');
        if ($activity->spotsLeft() === 0) {
            $activity->update(['status' => 'active']);
        }
    }

    /**
     * Leave an activity.
     *
     * @param Activity $activity
     * @param User $user
     * @throws ValidationException
     */
    public static function leave(Activity $activity, User $user): void
    {
        // Creatorul nu poate părăsi activitatea
        if ($activity->creator_id === $user->id) {
            throw ValidationException::withMessages([
                'leave' => 'Creatorul nu poate părăsi activitatea. Șterge activitatea în schimb.'
            ]);
        }

        // Verifică dacă este participant
        if (!$activity->hasJoined($user)) {
            throw ValidationException::withMessages([
                'leave' => 'Nu faci parte din această activitate.'
            ]);
        }

        // Şterge din participanţi
        $activity->participants()->detach($user->id);

        // Șterge confirmarea asociată
        ActivityConfirmation::where('activity_id', $activity->id)
            ->where('user_id', $user->id)
            ->delete();

        // Dacă starea era active și acum are locuri libere, revine la pending_participants
        $activity->load('participants');
        if ($activity->status === 'active' && $activity->spotsLeft() > 0) {
            $activity->update(['status' => 'pending_participants']);
        }
    }
}
