<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $me = $request->user();

        $threads = Message::select('partner_id', DB::raw('MAX(created_at) as last_at'))
            ->fromSub(function ($q) use ($me) {
                $q->from('messages')
                  ->selectRaw('CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END as partner_id, created_at', [$me->id])
                  ->where('sender_id', $me->id)->orWhere('receiver_id', $me->id);
            }, 'm')
            ->groupBy('partner_id')->orderByDesc('last_at')->get();

        $partners = User::whereIn('id', $threads->pluck('partner_id'))->get()->keyBy('id');
        return view('messages.index', compact('threads', 'partners'));
    }

    public function show(Request $request, User $user)
    {
        $me = $request->user();
        $messages = Message::where(function ($q) use ($me, $user) {
            $q->where('sender_id', $me->id)->where('receiver_id', $user->id);
        })->orWhere(function ($q) use ($me, $user) {
            $q->where('sender_id', $user->id)->where('receiver_id', $me->id);
        })->orderBy('created_at')->get();

        Message::where('sender_id', $user->id)->where('receiver_id', $me->id)
            ->whereNull('read_at')->update(['read_at' => now()]);

        return view('messages.show', ['partner' => $user, 'messages' => $messages]);
    }

    public function store(Request $request, User $user)
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $user->id,
            'body' => $data['body'],
        ]);
        return back();
    }
}
