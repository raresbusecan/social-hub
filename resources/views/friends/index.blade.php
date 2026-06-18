@extends('layouts.app')
@section('title', 'Friends')
@section('content')
<h1 class="text-4xl font-extrabold mb-1">Friends</h1>
<p class="text-slate-400 text-sm mb-6">Manage your connections and discover new people.</p>

<div class="grid md:grid-cols-2 gap-6">
    <div class="card p-6">
        <h3 class="font-bold mb-3">Friend requests ({{ $incoming->count() }})</h3>
        @forelse($incoming as $r)
            <div class="flex items-center gap-3 py-2 border-b border-slate-800 last:border-0">
                <img src="{{ $r->requester->avatarUrl() }}" class="w-9 h-9 rounded-full">
                <a href="{{ route('profile.show', $r->requester) }}" class="flex-1 text-sm">{{ $r->requester->name }}</a>
                <form method="POST" action="{{ route('friends.accept', $r) }}">@csrf
                    <button class="btn-primary px-3 py-1.5 rounded-full text-xs font-semibold">Accept</button>
                </form>
                <form method="POST" action="{{ route('friends.decline', $r) }}">@csrf @method('DELETE')
                    <button class="btn-outline px-3 py-1.5 rounded-full text-xs">Decline</button>
                </form>
            </div>
        @empty
            <p class="text-slate-500 text-sm">No pending requests.</p>
        @endforelse
    </div>

    <div class="card p-6">
        <h3 class="font-bold mb-3">Your friends ({{ $friends->count() }})</h3>
        @forelse($friends as $f)
            <div class="flex items-center gap-3 py-2 border-b border-slate-800 last:border-0">
                <img src="{{ $f->avatarUrl() }}" class="w-9 h-9 rounded-full">
                <a href="{{ route('profile.show', $f) }}" class="flex-1 text-sm">{{ $f->name }}</a>
                <a href="{{ route('messages.show', $f) }}" class="btn-outline px-3 py-1.5 rounded-full text-xs">Message</a>
                <form method="POST" action="{{ route('friends.remove', $f) }}" onsubmit="return confirm('Remove friend?')">@csrf @method('DELETE')
                    <button class="text-slate-500 hover:text-rose-400 text-xs"><i class="fa-solid fa-xmark"></i></button>
                </form>
            </div>
        @empty
            <p class="text-slate-500 text-sm">No friends yet — send a request below.</p>
        @endforelse
    </div>
</div>

@if($outgoing->isNotEmpty())
<div class="card p-6 mt-6">
    <h3 class="font-bold mb-3">Sent requests</h3>
    @foreach($outgoing as $o)
        <div class="flex items-center gap-3 py-1">
            <img src="{{ $o->addressee->avatarUrl() }}" class="w-7 h-7 rounded-full">
            <span class="text-sm">{{ $o->addressee->name }}</span><span class="text-xs text-slate-500">· pending</span>
        </div>
    @endforeach
</div>
@endif

<div class="card p-6 mt-6">
    <h3 class="font-bold mb-3">Discover people</h3>
    <div class="grid md:grid-cols-3 gap-3">
        @foreach($discover as $u)
        <div class="card p-4 flex items-center gap-3">
            <img src="{{ $u->avatarUrl() }}" class="w-10 h-10 rounded-full">
            <div class="flex-1">
                <a href="{{ route('profile.show', $u) }}" class="text-sm font-semibold">{{ $u->name }}</a>
                <div class="text-xs text-slate-500">{{ $u->location }}</div>
            </div>
            <form method="POST" action="{{ route('friends.request', $u) }}">@csrf
                <button class="btn-primary px-3 py-1.5 rounded-full text-xs font-semibold">Add</button>
            </form>
        </div>
        @endforeach
    </div>
</div>
@endsection
