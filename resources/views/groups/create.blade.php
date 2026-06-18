@extends('layouts.app')
@section('title', 'New group')
@section('content')
<div class="max-w-xl mx-auto card p-8">
    <h1 class="text-3xl font-extrabold mb-1">Create a group</h1>
    <p class="text-slate-400 text-sm mb-6">A shared space for chat & meetups.</p>
    <form method="POST" action="{{ route('groups.store') }}" class="space-y-4">@csrf
        <div><label class="text-sm">Name</label><input class="input" name="name" required></div>
        <div><label class="text-sm">Description</label><textarea class="input" name="description" rows="4"></textarea></div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_private" value="1"> Private (invite-only)</label>
        <button class="btn-primary px-5 py-2.5 rounded-full font-semibold">Create group</button>
    </form>
</div>
@endsection
