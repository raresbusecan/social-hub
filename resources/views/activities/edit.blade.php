@extends('layouts.app')
@section('title', 'Edit activity')
@section('content')
<div class="max-w-2xl mx-auto card p-8">
    <h1 class="text-3xl font-extrabold mb-6">Edit activity</h1>
    
    <livewire:activity-form :activity="$activity" />
</div>
@endsection