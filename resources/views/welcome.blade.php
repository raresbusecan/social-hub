@extends('layouts.app')
@section('title', 'Welcome')
@section('content')
<section class="text-center py-16">
    <h1 class="text-5xl md:text-6xl font-extrabold">Find people who do <span class="accent">what you love</span>.</h1>
    <p class="mt-6 text-lg text-slate-400 max-w-2xl mx-auto">Activitio is a social platform built around shared activities. Discover what's happening near you, create your own meetups, chat in groups, and make friends along the way.</p>
    <div class="mt-8 flex justify-center gap-3">
        <a href="{{ route('register') }}" class="btn-primary px-6 py-3 rounded-full font-semibold">Get started</a>
        <a href="{{ route('login') }}" class="btn-outline px-6 py-3 rounded-full font-semibold">I already have an account</a>
    </div>
</section>
<section class="grid md:grid-cols-3 gap-4 mt-10">
    @foreach([['fa-bolt','Activities','Create or join meetups with a few clicks.'],['fa-users','Groups','Build communities around shared interests.'],['fa-comment-dots','Chat','DM friends or talk together in group chats.']] as $f)
    <div class="card p-6">
        <i class="fa-solid {{ $f[0] }} text-2xl accent"></i>
        <h3 class="mt-3 text-xl font-bold">{{ $f[1] }}</h3>
        <p class="text-slate-400 text-sm mt-1">{{ $f[2] }}</p>
    </div>
    @endforeach
</section>
@endsection
