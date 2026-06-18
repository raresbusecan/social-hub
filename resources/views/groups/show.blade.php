@extends('layouts.app')
@section('title', $group->name)
@section('content')
@php $isAdmin = $group->isAdmin(auth()->user()); $isMember = $group->hasMember(auth()->user()); @endphp
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="card p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold">{{ $group->name }}</h1>
                    <p class="text-slate-400 text-sm mt-1">{{ $group->members->count() }} members · created by {{ $group->creator->name }}</p>
                </div>
                <div class="flex gap-2">
                    @if($isAdmin)
                        <a href="{{ route('groups.edit', $group) }}" class="btn-outline px-4 py-2 rounded-full text-sm"><i class="fa-solid fa-gear"></i></a>
                    @endif
                    @if($isMember && $group->creator_id !== auth()->id())
                        <form method="POST" action="{{ route('groups.leave', $group) }}">@csrf
                            <button class="btn-outline px-4 py-2 rounded-full text-sm">Leave</button>
                        </form>
                    @elseif(!$isMember)
                        <form method="POST" action="{{ route('groups.join', $group) }}">@csrf
                            <button class="btn-primary px-5 py-2 rounded-full font-semibold">Join group</button>
                        </form>
                    @endif
                </div>
            </div>
            <p class="text-slate-300 mt-4">{{ $group->description }}</p>
        </div>

        @if($isMember)
        <div class="card p-6">
            <h3 class="text-xl font-bold mb-4"><i class="fa-solid fa-comments accent mr-1"></i>Group chat</h3>
            <div class="space-y-3 mb-4 max-h-96 overflow-y-auto pr-2" id="chat">
                @forelse($messages as $m)
                <div class="flex gap-3">
                    <img src="{{ $m->user->avatarUrl() }}" class="w-9 h-9 rounded-full">
                    <div class="flex-1">
                        <div class="text-sm"><span class="font-semibold">{{ $m->user->name }}</span> <span class="text-slate-500 text-xs">· {{ $m->created_at->diffForHumans() }}</span></div>
                        <div class="text-slate-300 text-sm">{{ $m->body }}</div>
                    </div>
                    @if($isAdmin || $m->user_id === auth()->id())
                    <form method="POST" action="{{ route('groups.messages.destroy', [$group, $m]) }}">@csrf @method('DELETE')
                        <button class="text-slate-500 hover:text-rose-400 text-xs"><i class="fa-solid fa-xmark"></i></button>
                    </form>
                    @endif
                </div>
                @empty
                <p class="text-slate-500 text-sm">No messages yet — say hi!</p>
                @endforelse
            </div>
            <form method="POST" action="{{ route('groups.messages.store', $group) }}" class="flex gap-2">@csrf
                <input name="body" class="input flex-1" placeholder="Write a message..." required>
                <button class="btn-primary px-5 rounded-full font-semibold">Send</button>
            </form>
        </div>
        @else
            <div class="card p-6 text-slate-400 text-sm">Join the group to participate in the chat.</div>
        @endif
    </div>

    <div class="space-y-6">
        <div class="card p-6">
            <h3 class="font-bold mb-3">Members</h3>
            <div class="space-y-2">
                @foreach($group->members as $m)
                <div class="flex items-center gap-3">
                    <img src="{{ $m->avatarUrl() }}" class="w-8 h-8 rounded-full">
                    <a href="{{ route('profile.show', $m) }}" class="flex-1 text-sm">
                        {{ $m->name }}
                        @if($m->pivot->role === 'admin')<span class="text-xs accent">· admin</span>@endif
                    </a>
                    @if($isAdmin && $m->id !== $group->creator_id)
                        @if($m->pivot->role === 'member')
                        <form method="POST" action="{{ route('groups.members.promote', [$group, $m]) }}">@csrf
                            <button class="text-slate-400 hover:accent text-xs" title="Promote"><i class="fa-solid fa-crown"></i></button>
                        </form>
                        @else
                        <form method="POST" action="{{ route('groups.members.demote', [$group, $m]) }}">@csrf
                            <button class="text-slate-400 hover:accent text-xs" title="Demote"><i class="fa-solid fa-arrow-down"></i></button>
                        </form>
                        @endif
                        <form method="POST" action="{{ route('groups.members.remove', [$group, $m]) }}">@csrf @method('DELETE')
                            <button class="text-slate-500 hover:text-rose-400 text-xs"><i class="fa-solid fa-user-minus"></i></button>
                        </form>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<script>document.getElementById('chat')?.scrollTo(0, 1e9);</script>
@endsection
