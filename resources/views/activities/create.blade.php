@extends('layouts.app')
@section('title', 'New activity')
@section('content')
<div class="max-w-2xl mx-auto card p-8">
    <h1 class="text-3xl font-extrabold mb-1">Create an activity</h1>
    <p class="text-slate-400 text-sm mb-6">Tell people what you're organizing.</p>
    
    <livewire:activity-form />
</div>
@endsection