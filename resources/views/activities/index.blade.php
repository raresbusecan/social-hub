@extends('layouts.app')
@section('title', 'Activities')
@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-4xl font-extrabold">Activities</h1>
        <p class="text-slate-400 text-sm">Discover what's happening, or create your own.</p>
    </div>
    <a href="{{ route('activities.create') }}" 
       class="btn-primary rounded-full font-semibold px-4 py-2 text-sm hidden sm:inline-flex items-center gap-1">
        <i class="fa-solid fa-plus"></i>New activity
    </a>
    <a href="{{ route('activities.create') }}" 
       class="btn-primary rounded-full font-semibold w-10 h-10 flex items-center justify-center sm:hidden">
        <i class="fa-solid fa-plus"></i>
    </a>
</div>

<!-- TABS PENTRU ACTIVE / ARHIVĂ -->
<div class="flex border-b border-slate-800 mb-6 gap-2">
    <a href="{{ route('activities.index', array_merge(request()->except('view'), ['view' => 'active'])) }}" 
       class="pb-3 px-4 text-sm font-semibold border-b-2 transition {{ request('view', 'active') !== 'archive' ? 'border-amber-400 text-amber-400' : 'border-transparent text-slate-400 hover:text-slate-200' }}">
        <i class="fa-solid fa-bolt mr-1.5"></i>Active & Upcoming
    </a>
    <a href="{{ route('activities.index', array_merge(request()->except('view'), ['view' => 'archive'])) }}" 
       class="pb-3 px-4 text-sm font-semibold border-b-2 transition {{ request('view') === 'archive' ? 'border-amber-400 text-amber-400' : 'border-transparent text-slate-400 hover:text-slate-200' }}">
        <i class="fa-solid fa-box-archive mr-1.5"></i>Archived & Ended
    </a>
</div>

<!-- FILTRU -->
<form method="GET" class="card p-4 mb-6 flex flex-col md:flex-row gap-3">
    <input type="hidden" name="view" value="{{ request('view', 'active') }}">
    <input name="q" value="{{ request('q') }}" placeholder="Search title, location, description..." class="input flex-1">
    <select name="category" class="input md:w-56">
        <option value="">All categories</option>
        @foreach($categories as $c)
            <option value="{{ $c->slug }}" {{ request('category')===$c->slug?'selected':'' }}>{{ $c->name }}</option>
        @endforeach
    </select>
    <button class="btn-primary px-5 py-2 rounded-full font-semibold">Filter</button>
</form>

<!-- ACTIVITĂȚI -->
@if($activities->isEmpty())
    <div class="card p-10 text-center text-slate-400">
        No activities yet in this view. <a href="{{ route('activities.create') }}" class="accent">Be the first to create one.</a>
    </div>
@else
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($activities as $a)
    <a href="{{ route('activities.show', $a) }}" class="card p-5 hover:border-yellow-300/40 transition block group">
        
        <!-- HEADER: Category + Status -->
        <div class="flex items-center gap-2 mb-3 justify-between">
            <span class="chip" style="color: {{ $a->category->color ?? '#FCD34D' }}">
                <i class="fa-solid {{ $a->category->icon ?? 'fa-bolt' }}"></i>
                {{ $a->category->name }}
            </span>
            
            <!-- Status Badge -->
            @if($a->status === 'pending_participants')
                <span class="text-[11px] bg-blue-500/20 text-blue-400 px-2 py-0.5 rounded-full font-medium">👥 Recruiting</span>
            @elseif($a->status === 'active')
                <span class="text-[11px] bg-green-500/20 text-green-400 px-2 py-0.5 rounded-full font-medium">🟢 Active</span>
            @elseif($a->status === 'pending_confirmation')
                <span class="text-[11px] bg-yellow-500/20 text-yellow-400 px-2 py-0.5 rounded-full font-medium">⏳ Voting</span>
            @elseif($a->status === 'auto_finalized')
                <span class="text-[11px] bg-emerald-500/20 text-emerald-400 px-2 py-0.5 rounded-full font-medium">✓ Finalized</span>
            @elseif($a->status === 'admin_review')
                <span class="text-[11px] bg-orange-500/20 text-orange-400 px-2 py-0.5 rounded-full font-medium">👨‍⚖️ In Review</span>
            @elseif($a->status === 'expired')
                <span class="text-[11px] bg-slate-700/40 text-slate-400 px-2 py-0.5 rounded-full font-medium">Expired</span>
            @else
                <span class="text-[11px] bg-slate-800 text-slate-400 px-2 py-0.5 rounded-full font-medium capitalize">{{ $a->status }}</span>
            @endif
        </div>

        <!-- TITLU -->
        <h3 class="text-xl font-bold group-hover:text-amber-400 transition">{{ $a->title }}</h3>
        
        <!-- DESCRIPȚIE -->
        <p class="text-slate-400 text-sm mt-1 line-clamp-2">{{ $a->description }}</p>

        <!-- PARTICIPANTS PROGRESS -->
        @php
            $participantCount = $a->participants->count();
            $maxParticipants = $a->max_participants;
            $percentage = $maxParticipants > 0 ? ($participantCount / $maxParticipants) * 100 : 0;
        @endphp
        
        <div class="mt-3 mb-3">
            <div class="flex justify-between items-center mb-1">
                <span class="text-xs font-semibold text-slate-400">
                    <i class="fa-solid fa-users me-1"></i>{{ $participantCount }}/{{ $maxParticipants }}
                </span>
                <span class="text-xs text-slate-500">{{ round($percentage) }}%</span>
            </div>
            <div class="w-full bg-slate-700 h-2 rounded-full overflow-hidden">
                <div class="bg-amber-400 h-full transition-all" style="width: {{ $percentage }}%"></div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="flex items-center justify-between mt-4 text-xs text-slate-500 pt-3 border-t border-slate-700">
            <span>
                <i class="fa-solid fa-location-dot mr-1"></i>
                {{ Str::limit($a->location, 20) }}
            </span>
            <span>by {{ $a->creator->name }}</span>
        </div>

        <!-- DATA ȘI ORA -->
        <div class="mt-2 text-xs text-slate-400">
            <i class="fa-solid fa-clock me-1 text-amber-400"></i>
            {{ $a->starts_at->format('M j, H:i') }}
            @if($a->ends_at)
                - {{ $a->ends_at->format($a->ends_at->isSameDay($a->starts_at) ? 'H:i' : 'M j, H:i') }}
            @endif
        </div>

        <!-- VOTE BUTTONS FOR PARTICIPANTS -->
        @if($a->status === 'pending_confirmation' && auth()->check() && $a->hasJoined(auth()->user()))
            @php
                $myConfirmation = $a->confirmations->where('user_id', auth()->id())->first();
            @endphp
            <div class="mt-4 pt-3 border-t border-slate-750/80" onclick="event.preventDefault(); event.stopPropagation();">
                @if(!$myConfirmation || $myConfirmation->confirmation_status === 'pending')
                    <div class="text-[11px] text-amber-400 font-bold uppercase tracking-wider mb-2">Did this activity complete?</div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('activities.confirm-completion', $a) }}" class="flex-1">
                            @csrf
                            <input type="hidden" name="status" value="completed">
                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-slate-950 text-xs font-semibold py-1.5 px-3 rounded-lg w-full transition">
                                Finalizată
                            </button>
                        </form>
                        <form method="POST" action="{{ route('activities.confirm-completion', $a) }}" class="flex-1">
                            @csrf
                            <input type="hidden" name="status" value="not_completed">
                            <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-slate-950 text-xs font-semibold py-1.5 px-3 rounded-lg w-full transition">
                                Nefinalizată
                            </button>
                        </form>
                    </div>
                @else
                    <div class="text-xs font-medium text-slate-400">
                        Votul tău: 
                        <span class="{{ $myConfirmation->confirmation_status === 'completed' ? 'text-emerald-400' : 'text-rose-400' }} font-bold">
                            {{ $myConfirmation->confirmation_status === 'completed' ? 'Finalizată' : 'Nefinalizată' }}
                        </span>
                    </div>
                @endif
            </div>
        @endif
    </a>
    @endforeach
</div>

<div class="mt-6">{{ $activities->links() }}</div>
@endif
@endsection