<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(User $user)
    {
        $user->load(['activities.category', 'joinedActivities.category', 'groups']);
        $friendsList = $user->friends();
        $isFriend    = auth()->user()->isFriendsWith($user);
        $photos      = $user->photos()->with('activity')->latest()->get();
        
        // Unește activitățile create și cele la care participă, apoi sortează descrescător după data începerii
        $allActivities = $user->activities->merge($user->joinedActivities)->unique('id')->sortByDesc('starts_at');
        
        $activeActivities = $allActivities->filter(function ($activity) {
            return in_array($activity->status, ['pending_participants', 'active', 'pending_confirmation']);
        })->take(5);

        $archiveActivities = $allActivities->filter(function ($activity) {
            return in_array($activity->status, ['auto_finalized', 'admin_review', 'expired']);
        })->take(5);

        $stats = [
            'activities_created' => $user->activities()->count(),
            'activities_joined'  => $user->joinedActivities()->count(),
            'friends'            => $friendsList->count(),
            'groups'             => $user->groups()->count(),
        ];
        return view('profile.show', compact(
            'user', 'friendsList', 'isFriend', 'stats', 'photos', 'activeActivities', 'archiveActivities'
        ));
    }

    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:80'],
            'bio'         => ['nullable', 'string', 'max:500'],
            'location'    => ['nullable', 'string', 'max:120'],
            'website'     => ['nullable', 'url', 'max:200'],
            'birthday'    => ['nullable', 'date', 'before:today'],
            'interests'   => ['nullable', 'array'],
            'interests.*' => ['string', 'max:30'],
            'avatar'      => ['nullable', 'image', 'max:2048'],
            'cover_photo' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) Storage::disk('public')->delete($user->avatar);
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->hasFile('cover_photo')) {
            if ($user->cover_photo) Storage::disk('public')->delete($user->cover_photo);
            $data['cover_photo'] = $request->file('cover_photo')->store('covers', 'public');
        }

        $user->update($data);
        return redirect()->route('profile.show', $user)->with('status', 'Profile updated!');
    }
}
