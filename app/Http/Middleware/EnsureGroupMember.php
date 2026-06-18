<?php

namespace App\Http\Middleware;

use App\Models\Group;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGroupMember
{
    public function handle(Request $request, Closure $next): Response
    {
        $group = $request->route('group');
        if (! $group instanceof Group) {
            $group = Group::findOrFail($group);
        }
        abort_unless($group->hasMember($request->user()), 403, 'Join the group first.');
        return $next($request);
    }
}
