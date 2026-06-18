@extends('layouts.app')
@section('title', 'Messages')
@section('content')
<h1 class="text-4xl font-extrabold mb-1">Messages</h1>
<p class="text-slate-400 text-sm mb-6">Private conversations with friends.</p>

<div class="card p-2">
    @forelse($threads as $t)
        @php $p = $partners[$t->partner_id] ?? null; @endphp
        @if($p)
        <a href="{{ route('messages.show', $p) }}" class="flex items-center gap-3 p-3 hover:bg-slate-800/60 rounded-lg">
            <img src="{{ $p->avatarUrl() }}" class="w-10 h-10 rounded-full">
            <div class="flex-1">
                <div class="font-semibold">{{ $p->name }}</div>
                <div class="text-xs text-slate-500">Last activity {{ \Carbon\Carbon::parse($t->last_at)->diffForHumans() }}</div>
            </div>
            <i class="fa-solid fa-chevron-right text-slate-600"></i>
        </a>
        @endif
    @empty
        <p class="p-6 text-slate-500 text-sm">No conversations yet. <a href="{{ route('friends.index') }}" class="accent">Find a friend</a> to start chatting.</p>
    @endforelse
</div>
@endsection
