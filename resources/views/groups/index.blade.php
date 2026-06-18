@extends('layouts.app')
@section('title', 'Groups')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-4xl font-extrabold">Groups</h1>
        <p class="text-slate-400 text-sm">Build communities around shared interests.</p>
    </div>
    <a href="{{ route('groups.create') }}" class="btn-primary px-4 py-2 rounded-full text-sm font-semibold"><i class="fa-solid fa-plus mr-1"></i>New group</a>
</div>

<section class="mb-10">
    <h2 class="text-xl font-bold mb-3">Your groups</h2>
    @if($myGroups->isEmpty())
        <div class="card p-6 text-slate-400">You're not in any groups yet.</div>
    @else
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-3">
        @foreach($myGroups as $g)
        <a href="{{ route('groups.show', $g) }}" class="card p-5 hover:border-yellow-300/40 block">
            <div class="flex items-center gap-2 mb-2">
                <i class="fa-solid fa-users accent"></i>
                <span class="font-bold">{{ $g->name }}</span>
                @if($g->pivot->role === 'admin')<span class="chip text-xs">admin</span>@endif
            </div>
            <p class="text-slate-400 text-sm line-clamp-2">{{ $g->description }}</p>
        </a>
        @endforeach
    </div>
    @endif
</section>

<section>
    <h2 class="text-xl font-bold mb-3">Discover groups</h2>
    @if($discover->isEmpty())
        <div class="card p-6 text-slate-400">No public groups to discover right now.</div>
    @else
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-3">
        @foreach($discover as $g)
        <div class="card p-5">
            <div class="flex items-center justify-between mb-2">
                <a href="{{ route('groups.show', $g) }}" class="font-bold accent">{{ $g->name }}</a>
                <span class="text-xs text-slate-500">{{ $g->members_count }} members</span>
            </div>
            <p class="text-slate-400 text-sm line-clamp-2 mb-3">{{ $g->description }}</p>
            <form method="POST" action="{{ route('groups.join', $g) }}">@csrf
                <button class="btn-outline px-4 py-1.5 rounded-full text-sm">Join</button>
            </form>
        </div>
        @endforeach
    </div>
    @endif
</section>
@endsection
