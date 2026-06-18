<?php

namespace App\Services;

use App\Models\User;

class PointsService
{

    // Acordă puncte la finalizare
    public static function addCompletionPoints(User $user, int $points = 200)
    {
        $stats = $user->statistics()->firstOrCreate([]); 
        $stats->total_points += $points;
        $stats->activities_completed += 1;
        $stats->save();
        
        self::checkLevelUp($user);
    }

    // Calculează nivel din puncte
    public static function checkLevelUp(User $user)
    {
        $stats = $user->statistics()->firstOrCreate([]);
        $totalPoints = $stats->total_points;
        
        $newLevel = 1;
        $cumulative = 0;
        
        for ($i = 1; $i <= 90; $i++) {
            $pointsForLevel = round(100 * pow(1.032, $i - 1));
            if ($cumulative + $pointsForLevel <= $totalPoints) {
                $cumulative += $pointsForLevel;
                $newLevel = $i + 1;
            } else {
                break;
            }
        }
        
        $stats->current_level = min($newLevel, 91); // Max nivel 90
        $stats->save();
    }
}