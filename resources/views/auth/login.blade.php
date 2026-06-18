@extends('layouts.app')
@section('title', 'Log in')
@section('content')
<div class="max-w-md mx-auto card p-8 mt-10">
    <h1 class="text-3xl font-extrabold mb-1">Welcome back</h1>
    <p class="text-slate-400 text-sm mb-6">Log in to continue your journey.</p>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
        <div><label class="text-sm">Email</label><input class="input" type="email" name="email" value="{{ old('email') }}" required></div>
        <div><label class="text-sm">Password</label><input class="input" type="password" name="password" required></div>
        <label class="text-sm flex items-center gap-2"><input type="checkbox" name="remember"> Remember me</label>
        <button class="btn-primary px-5 py-2.5 rounded-full font-semibold w-full">Log in</button>
    </form>
    <p class="text-sm text-slate-400 mt-4">No account? <a href="{{ route('register') }}" class="accent">Create one</a></p>
</div>
@endsection
