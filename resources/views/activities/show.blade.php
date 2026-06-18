@extends('layouts.app')
@section('title', $activity->title)
@section('content')
<div class="max-w-3xl mx-auto">
    
    <!-- HEADER -->
    <div class="card p-8 mb-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <span class="chip mb-3" style="color: {{ $activity->category->color ?? '#FCD34D' }}">
                    <i class="fa-solid {{ $activity->category->icon ?? 'fa-bolt' }}"></i>
                    {{ $activity->category->name }}
                </span>
                <h1 class="text-4xl font-extrabold">{{ $activity->title }}</h1>
            </div>
            
            <!-- CREATORULUI I SE ARATĂ OPȚIUNI DE EDIT -->
            @if(auth()->id() === $activity->creator_id)
            <div class="flex gap-2">
                <a href="{{ route('activities.edit', $activity) }}" class="btn-secondary px-4 py-2 rounded-full">
                    <i class="fa-solid fa-edit"></i> Edit
                </a>
                <form method="POST" action="{{ route('activities.destroy', $activity) }}" class="inline" onsubmit="return confirm('Delete activity?');">
                    @csrf @method('DELETE')
                    <button class="btn-danger px-4 py-2 rounded-full">
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                </form>
            </div>
            @endif
        </div>

        <!-- INFO -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-700">
            <div>
                <span class="text-xs text-slate-400 block mb-1">DATE & TIME</span>
                <span class="font-semibold">
                    {{ $activity->starts_at->format('M j, H:i') }}
                    @if($activity->ends_at)
                        <br><small class="text-slate-400">to {{ $activity->ends_at->format('H:i') }}</small>
                    @endif
                </span>
            </div>
            <div>
                <span class="text-xs text-slate-400 block mb-1">LOCATION</span>
                <span class="font-semibold">{{ $activity->location }}</span>
            </div>
            <div>
                <span class="text-xs text-slate-400 block mb-1">CREATOR</span>
                <span class="font-semibold">{{ $activity->creator->name }}</span>
            </div>
            <div>
                <span class="text-xs text-slate-400 block mb-1">STATUS</span>
                @if($activity->status === 'pending_participants')
                    <span class="font-semibold text-blue-400">👥 Recruiting</span>
                @elseif($activity->status === 'active')
                    <span class="font-semibold text-green-400">🟢 Active</span>
                @elseif($activity->status === 'pending_confirmation')
                    <span class="font-semibold text-yellow-400">⏳ Voting</span>
                @elseif($activity->status === 'auto_finalized')
                    <span class="font-semibold text-emerald-400">✓ Finalized</span>
                @elseif($activity->status === 'admin_review')
                    <span class="font-semibold text-orange-400">👨‍⚖️ In Review</span>
                @elseif($activity->status === 'expired')
                    <span class="font-semibold text-slate-400">Expired</span>
                @else
                    <span class="font-semibold text-slate-300 capitalize">{{ $activity->status }}</span>
                @endif
            </div>
        </div>
    </div>

    <!-- DESCRIPTION -->
    <div class="card p-8 mb-6">
        <h2 class="text-2xl font-bold mb-4">About</h2>
        <p class="text-slate-300 leading-relaxed">{{ $activity->description }}</p>
    </div>

    <!-- PARTICIPANTS -->
    <div class="card p-8 mb-6">
        <h2 class="text-2xl font-bold mb-4">Participants</h2>
        
        @php
            $participantCount = $activity->participants()->count();
            $maxParticipants = $activity->max_participants;
            $percentage = $maxParticipants > 0 ? ($participantCount / $maxParticipants) * 100 : 0;
        @endphp

        <div class="mb-4">
            <div class="flex justify-between items-center mb-2">
                <span class="font-semibold">{{ $participantCount }}/{{ $maxParticipants }} joined</span>
                <span class="text-sm text-slate-400">{{ round($percentage) }}%</span>
            </div>
            <div class="w-full bg-slate-700 h-3 rounded-full overflow-hidden">
                <div class="bg-amber-400 h-full transition-all" style="width: {{ $percentage }}%"></div>
            </div>
        </div>

        <!-- LISTA PARTICIPANȚI -->
        @if($activity->participants->count() > 0)
            <div class="space-y-2 mb-6">
                @foreach($activity->participants as $participant)
                <div class="flex items-center justify-between p-3 bg-slate-800/50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-amber-400/20 flex items-center justify-center">
                            <span class="font-bold text-amber-400">{{ strtoupper($participant->name[0]) }}</span>
                        </div>
                        <div>
                            <span class="font-semibold">{{ $participant->name }}</span>
                            @if($participant->id === $activity->creator_id)
                                <span class="text-xs bg-blue-500/20 text-blue-400 px-2 py-0.5 rounded ml-2">Creator</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        <!-- JOIN/LEAVE BUTTONS -->
        @if(auth()->check())
            @if(auth()->id() === $activity->creator_id)
                <!-- Creator nu poate join/leave -->
                <div class="alert alert-info rounded-lg py-3 text-center bg-slate-800 text-slate-400 border border-slate-700">
                    You are the creator of this activity
                </div>
            @elseif($activity->participants->contains(auth()->id()))
                <!-- LEAVE BUTTON -->
                @if($activity->starts_at && now()->isBefore($activity->starts_at))
                    <form method="POST" action="{{ route('activities.leave', $activity) }}">
                        @csrf
                        <button class="btn-outline w-full rounded-lg py-3 font-semibold text-red-400">
                            <i class="fa-solid fa-sign-out-alt me-2"></i>Leave Activity
                        </button>
                    </form>
                @else
                    <div class="alert bg-slate-800 text-slate-400 border border-slate-700 rounded-lg py-3 text-center">
                        <i class="fa-solid fa-lock me-2"></i>Activity has started or ended (cannot leave)
                    </div>
                @endif
            @else
                <!-- JOIN BUTTON -->
                @if($activity->starts_at && now()->isAfter($activity->starts_at->copy()->subHours(2)))
                    <div class="alert bg-slate-800 text-slate-400 border border-slate-700 rounded-lg py-3 text-center">
                        <i class="fa-solid fa-lock me-2"></i>Registrations closed (deadline passed)
                    </div>
                @elseif($participantCount < $maxParticipants)
                    <form method="POST" action="{{ route('activities.join', $activity) }}">
                        @csrf
                        <button class="btn-primary w-full rounded-lg py-3 font-semibold">
                            <i class="fa-solid fa-user-plus me-2"></i>Join Activity
                        </button>
                    </form>
                @else
                    <div class="alert alert-warning rounded-lg py-3 text-center bg-slate-800 text-amber-400 border border-slate-700">
                        Activity is full
                    </div>
                @endif
            @endif
        @else
            <div class="alert alert-info rounded-lg py-3 text-center bg-slate-800 text-slate-400 border border-slate-700">
                <a href="{{ route('login') }}" class="accent">Login</a> to join this activity
            </div>
        @endif
    </div>

    <!-- CONFIRMATION STATUS (apare după ce data se termină) -->
    @if($activity->status === 'pending_confirmation' && auth()->check() && $activity->participants->contains(auth()->id()))
    @php
        $approvedCount = $activity->approvedParticipants->count();
        $completedVotes = $activity->confirmations->where('confirmation_status', 'completed')->count();
        $notCompletedVotes = $activity->confirmations->where('confirmation_status', 'not_completed')->count();
        
        $myConf = $activity->confirmations->where('user_id', auth()->id())->first();
        $progressPct = $approvedCount > 0 ? ($completedVotes / $approvedCount) * 100 : 0;
    @endphp
    <div class="card p-8 mb-6 border-amber-400/50 bg-amber-400/5">
        <h2 class="text-2xl font-bold mb-1">Activity Completion</h2>
        <p class="text-slate-400 text-sm mb-4">Did this activity complete successfully as planned?</p>
        
        @if($myConf && $myConf->confirmation_status !== 'pending')
            <div class="p-3 bg-slate-850 rounded-xl border border-slate-700/50 mb-4 text-sm">
                Votul tău înregistrat: 
                <span class="{{ $myConf->confirmation_status === 'completed' ? 'text-emerald-400' : 'text-rose-400' }} font-bold">
                    {{ $myConf->confirmation_status === 'completed' ? 'Finalizată (Completed)' : 'Nefinalizată (Cancelled)' }}
                </span>
            </div>
        @endif

        <div class="flex gap-4">
            <form method="POST" action="{{ route('activities.confirm-completion', $activity) }}" class="flex-1">
                @csrf
                <input type="hidden" name="status" value="completed">
                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-slate-950 w-full rounded-lg py-3 font-bold transition shadow-md">
                    <i class="fa-solid fa-check-circle me-2"></i>Finalizată
                </button>
            </form>
            
            <form method="POST" action="{{ route('activities.confirm-completion', $activity) }}" class="flex-1">
                @csrf
                <input type="hidden" name="status" value="not_completed">
                <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-slate-950 w-full rounded-lg py-3 font-bold transition shadow-md">
                    <i class="fa-solid fa-times-circle me-2"></i>Nefinalizată
                </button>
            </form>
        </div>

        <!-- LIVE PROGRESS -->
        <div class="mt-6 p-4 bg-slate-800/50 rounded-lg">
            <div class="text-xs text-slate-400 mb-2 font-semibold uppercase tracking-wider flex justify-between">
                <span>Voturi "Finalizată": {{ $completedVotes }} din {{ $approvedCount }}</span>
                <span>Trecere automată la 80%</span>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex-1 bg-slate-700 h-2 rounded-full overflow-hidden">
                    <div class="bg-emerald-400 h-full transition-all" style="width: {{ $progressPct }}%"></div>
                </div>
                <span class="font-bold text-sm text-emerald-400">{{ round($progressPct) }}%</span>
            </div>
            @if($notCompletedVotes > 0)
                <div class="text-xs text-rose-400 mt-2 font-medium">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                    {{ $notCompletedVotes }} participant(i) au raportat activitatea ca fiind "Nefinalizată".
                </div>
            @endif
        </div>
    </div>
    @endif

</div>
@endsection