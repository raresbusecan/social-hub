@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="max-w-md mx-auto card p-8 mt-10">
    <h1 class="text-3xl font-extrabold mb-1">Join Activitio</h1>
    <p class="text-slate-400 text-sm mb-6">Find your people. Create your first activity in minutes.</p>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">@csrf
        <div><label class="text-sm">Name</label><input class="input" name="name" value="{{ old('name') }}" required></div>
        <div><label class="text-sm">Email</label><input class="input" type="email" name="email" value="{{ old('email') }}" required></div>
        <div><label class="text-sm">Password</label><input class="input" type="password" name="password" required></div>
        <div><label class="text-sm">Confirm password</label><input class="input" type="password" name="password_confirmation" required></div>
        <button class="btn-primary px-5 py-2.5 rounded-full font-semibold w-full">Create account</button>
    </form>
    <p class="text-sm text-slate-400 mt-4">Already have an account? <a href="{{ route('login') }}" class="accent">Log in</a></p>
</div>
@endsection
