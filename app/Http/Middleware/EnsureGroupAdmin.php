<?php

namespace App\Http\Middleware;

use App\Models\Group;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGroupAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $group = $request->route('group');
        if (! $group instanceof Group) {
            $group = Group::findOrFail($group);
        }
        abort_unless($group->isAdmin($request->user()), 403, 'Only group admins can do this.');
        return $next($request);
    }
}
