<?php

namespace App\Http\Middleware;

use App\Models\Activity;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActivityAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $activity = $request->route('activity');
        if (! $activity instanceof Activity) {
            $activity = Activity::findOrFail($activity);
        }
        abort_unless($activity->isAdmin($request->user()), 403, 'Only the activity creator can do this.');
        return $next($request);
    }
}
