<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\ActivityConfirmation;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class ActivityFinalizationService
{
    /**
     * Update statuses dynamically for all activities.
     */
    public static function updateStatuses(): void
    {
        $now = now();

        // 1. pending_participants -> expired (dacă starts_at - 2 hours a trecut și nu s-a completat)
        Activity::where('status', 'pending_participants')
            ->where('starts_at', '<=', $now->copy()->addHours(2))
            ->update(['status' => 'expired']);

        // 2. active -> pending_confirmation (dacă ends_at <= acum)
        $endedActive = Activity::where('status', 'active')
            ->where('ends_at', '<=', $now)
            ->get();

        foreach ($endedActive as $activity) {
            $activity->update([
                'status' => 'pending_confirmation',
                'confirmation_deadline' => $activity->ends_at ? $activity->ends_at->copy()->addDays(2) : $now->copy()->addDays(2)
            ]);

            // Asigură rânduri de confirmare 'pending' pentru toți participanții aprobați
            foreach ($activity->approvedParticipants as $participant) {
                ActivityConfirmation::firstOrCreate([
                    'activity_id' => $activity->id,
                    'user_id' => $participant->id,
                ], [
                    'confirmation_status' => 'pending',
                ]);
            }
        }

        // 3. pending_confirmation -> admin_review (dacă s-a depășit termenul de confirmare de 2 zile)
        Activity::where('status', 'pending_confirmation')
            ->where(function ($query) use ($now) {
                $query->where('confirmation_deadline', '<=', $now)
                      ->orWhere('ends_at', '<=', $now->copy()->subDays(2));
            })
            ->update(['status' => 'admin_review']);
    }

    /**
     * Record a user's completion confirmation.
     *
     * @param Activity $activity
     * @param User $user
     * @param string $status
     * @throws ValidationException
     */
    public static function confirmCompletion(Activity $activity, User $user, string $status): void
    {
        // 1. Verifică dacă starea este pending_confirmation
        if ($activity->status !== 'pending_confirmation') {
            throw ValidationException::withMessages([
                'confirmation' => 'Această activitate nu este în perioada de confirmare.'
            ]);
        }

        // 2. Verifică dacă utilizatorul este un participant aprobat
        if (!$activity->approvedParticipants()->where('user_id', $user->id)->exists()) {
            throw ValidationException::withMessages([
                'confirmation' => 'Doar participanții aprobați pot confirma finalizarea.'
            ]);
        }

        // 3. Înregistrează sau actualizează confirmarea
        ActivityConfirmation::updateOrCreate(
            ['activity_id' => $activity->id, 'user_id' => $user->id],
            ['confirmation_status' => $status, 'confirmed_at' => now()]
        );

        // 4. Evaluează starea curentă a voturilor pentru finalizare sau trimitere la review
        self::checkAndFinalize($activity);
    }

    /**
     * Check confirmations and finalize/dispute the activity.
     */
    public static function checkAndFinalize(Activity $activity): void
    {
        $participantsCount = $activity->approvedParticipants()->count();
        if ($participantsCount === 0) {
            return;
        }

        // Preia toate confirmările înregistrate
        $confirmations = ActivityConfirmation::where('activity_id', $activity->id)->get();
        
        $completedCount = $confirmations->where('confirmation_status', 'completed')->count();
        $notCompletedCount = $confirmations->where('confirmation_status', 'not_completed')->count();

        $completedPercentage = ($completedCount / $participantsCount) * 100;
        $notCompletedPercentage = ($notCompletedCount / $participantsCount) * 100;

        // A. Dacă >= 80% din total au selectat "completed" (finalizată), se finalizează imediat
        if ($completedPercentage >= 80) {
            self::finalizeActivity($activity);
            return;
        }

        // B. Dacă > 20% au selectat "not_completed" (nefinalizată), devine imposibil să atingem 80% completed
        // Se trimite imediat spre verificare (admin_review)
        if ($notCompletedPercentage > 20) {
            $activity->update(['status' => 'admin_review']);
            return;
        }

        // C. Dacă s-a scurs termenul de 2 zile de decizie și nu s-a atins pragul de 80%
        if ($activity->confirmation_deadline && $activity->confirmation_deadline->isPast()) {
            $activity->update(['status' => 'admin_review']);
        }
    }

    /**
     * Mark activity as finalized and award points to participants.
     */
    private static function finalizeActivity(Activity $activity): void
    {
        // Acordă puncte pentru toți participanții aprobați
        foreach ($activity->approvedParticipants as $participant) {
            PointsService::addCompletionPoints($participant);
        }

        // Marchează activitatea ca auto_finalized
        $activity->update(['status' => 'auto_finalized']);
    }
}