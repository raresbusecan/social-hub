<?php

namespace App\Http\Controllers;

use App\Models\Friendship;
use App\Models\User;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $friends = $user->friends();
        $incoming = Friendship::with('requester')
            ->where('friend_id', $user->id)->where('status', 'pending')->latest()->get();
        $outgoing = Friendship::with('addressee')
            ->where('user_id', $user->id)->where('status', 'pending')->latest()->get();

        $discover = User::where('id', '!=', $user->id)
            ->whereNotIn('id', $friends->pluck('id'))
            ->whereNotIn('id', $incoming->pluck('user_id'))
            ->whereNotIn('id', $outgoing->pluck('friend_id'))
            ->latest()->take(12)->get();

        return view('friends.index', compact('friends', 'incoming', 'outgoing', 'discover'));
    }

    public function send(Request $request, User $user)
    {
        $me = $request->user();
        abort_if($user->id === $me->id, 422, 'Cannot friend yourself.');

        $existing = Friendship::where(function ($q) use ($me, $user) {
            $q->where('user_id', $me->id)->where('friend_id', $user->id);
        })->orWhere(function ($q) use ($me, $user) {
            $q->where('user_id', $user->id)->where('friend_id', $me->id);
        })->first();

        if ($existing) {
            return back()->with('status', 'Friend request already exists.');
        }

        Friendship::create([
            'user_id' => $me->id,
            'friend_id' => $user->id,
            'status' => 'pending',
        ]);
        return back()->with('status', 'Friend request sent.');
    }

    public function accept(Request $request, Friendship $friendship)
    {
        abort_unless($friendship->friend_id === $request->user()->id, 403);
        $friendship->update(['status' => 'accepted']);
        return back()->with('status', 'Friend added.');
    }

    public function decline(Request $request, Friendship $friendship)
    {
        abort_unless($friendship->friend_id === $request->user()->id, 403);
        $friendship->delete();
        return back()->with('status', 'Friend request declined.');
    }

    public function remove(Request $request, User $user)
    {
        $me = $request->user();
        Friendship::where(function ($q) use ($me, $user) {
            $q->where('user_id', $me->id)->where('friend_id', $user->id);
        })->orWhere(function ($q) use ($me, $user) {
            $q->where('user_id', $user->id)->where('friend_id', $me->id);
        })->delete();
        return back()->with('status', 'Friend removed.');
    }
}
