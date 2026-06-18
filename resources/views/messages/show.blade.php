@extends('layouts.app')
@section('title', 'Chat with '.$partner->name)
@section('content')
<div class="card p-6">
    <div class="flex items-center gap-3 mb-4">
        <a href="{{ route('messages.index') }}" class="text-slate-400 hover:accent"><i class="fa-solid fa-arrow-left"></i></a>
        <img src="{{ $partner->avatarUrl() }}" class="w-10 h-10 rounded-full">
        <div>
            <a href="{{ route('profile.show', $partner) }}" class="font-bold">{{ $partner->name }}</a>
            <div class="text-xs text-slate-500">{{ $partner->location }}</div>
        </div>
    </div>

    <div class="space-y-3 mb-4 max-h-[500px] overflow-y-auto" id="chat">
        @forelse($messages as $m)
            @php $mine = $m->sender_id === auth()->id(); @endphp
            <div class="flex {{ $mine ? 'justify-end' : '' }}">
                <div class="max-w-md {{ $mine ? 'bg-yellow-300 text-slate-900' : 'bg-slate-800' }} px-4 py-2 rounded-2xl">
                    <div class="text-sm">{{ $m->body }}</div>
                    <div class="text-[10px] mt-1 opacity-60 text-right">{{ $m->created_at->format('H:i') }}</div>
                </div>
            </div>
        @empty
            <p class="text-slate-500 text-sm text-center py-6">Say hi 👋</p>
        @endforelse
    </div>

    <form method="POST" action="{{ route('messages.store', $partner) }}" class="flex gap-2">@csrf
        <input name="body" class="input flex-1" placeholder="Type a message..." required autofocus>
        <button class="btn-primary px-5 rounded-full font-semibold"><i class="fa-solid fa-paper-plane"></i></button>
    </form>
</div>
<script>document.getElementById('chat')?.scrollTo(0, 1e9);</script>
@endsection
