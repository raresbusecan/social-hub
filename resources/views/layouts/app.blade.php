<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Activitio') · {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css">
    <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/bundle.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #0F172A; color: #E2E8F0; }
        h1,h2,h3,.brand { font-family: 'Bricolage Grotesque', sans-serif; letter-spacing: -0.02em; }
        .accent { color: #FCD34D; }
        .btn-primary { background: #FCD34D; color: #0F172A; transition: all .2s; }
        .btn-primary:hover { background: #FBBF24; transform: translateY(-1px); }
        .btn-outline { border:1px solid #334155; color:#E2E8F0; transition: all .2s; }
        .btn-outline:hover { background:#1E293B; }
        .card { background:#1E293B; border:1px solid #334155; border-radius:14px; }
        .input { background:#0F172A; border:1px solid #334155; border-radius:10px; color:#E2E8F0; padding:.65rem .85rem; width:100%; }
        .input:focus { outline:none; border-color:#FCD34D; box-shadow:0 0 0 3px rgba(252,211,77,.15); }
        .chip { display:inline-flex; align-items:center; gap:.35rem; padding:.25rem .65rem; border-radius:999px; background:#0F172A; border:1px solid #334155; font-size:.75rem; }
        a.nav-link { padding:.5rem .85rem; border-radius:8px; }
        a.nav-link:hover { background:#1E293B; }
        a.nav-link.active { background:#1E293B; color:#FCD34D; }
        .badge-count { background:#FCD34D; color:#0F172A; font-size:.65rem; font-weight:700; border-radius:999px; padding:.1rem .4rem; margin-left:.25rem; }
        /* Leaflet map fix */
        #activity-map { min-height: 256px; }
        .leaflet-container { background: #0f172a !important; }
        .leaflet-tile-pane { filter: brightness(0.9) contrast(1.05); }
    </style>
</head>
<body class="min-h-screen">
@auth
<nav class="border-b border-slate-800 bg-slate-900/80 backdrop-blur sticky top-0 z-40">
    <div class="max-w-6xl mx-auto px-6 py-3 flex items-center gap-4">
        <a href="{{ route('activities.index') }}" class="brand text-xl font-extrabold">
            <span class="accent">⬢</span> Activitio
        </a>

        {{-- Linkuri desktop --}}
        <div class="hidden md:flex items-center gap-1 ml-6 text-sm">
            <a href="{{ route('activities.index') }}" class="nav-link {{ request()->routeIs('activities.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bolt mr-1"></i>Activities
            </a>
            <a href="{{ route('groups.index') }}" class="nav-link {{ request()->routeIs('groups.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users mr-1"></i>Groups
            </a>
            <a href="{{ route('friends.index') }}" class="nav-link {{ request()->routeIs('friends.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-group mr-1"></i>Friends
                @if($pendingRequests ?? 0)<span class="badge-count">{{ $pendingRequests }}</span>@endif
            </a>
            <a href="{{ route('messages.index') }}" class="nav-link {{ request()->routeIs('messages.*') ? 'active' : '' }}">
                <i class="fa-solid fa-comment-dots mr-1"></i>Messages
                @if($unreadMessages ?? 0)<span class="badge-count">{{ $unreadMessages }}</span>@endif
            </a>
        </div>

        <div class="ml-auto flex items-center gap-3">
            {{-- Burger button - primul pe mobile --}}
            <button id="burger-btn" class="md:hidden flex flex-col gap-1.5 p-2 rounded-lg hover:bg-slate-800 transition-colors" aria-label="Deschide meniu">
                <span class="block w-5 h-0.5 bg-slate-300 rounded transition-all"></span>
                <span class="block w-5 h-0.5 bg-slate-300 rounded transition-all"></span>
                <span class="block w-5 h-0.5 bg-slate-300 rounded transition-all"></span>
            </button>

            <a href="{{ route('profile.show', auth()->user()) }}" class="flex items-center gap-2 text-sm">
                <img src="{{ auth()->user()->avatarUrl() }}" class="w-8 h-8 rounded-full border border-slate-700">
                <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="btn-outline px-3 py-1.5 rounded-lg text-sm">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>

    {{-- Meniu mobil --}}
    <div id="mobile-menu" class="hidden md:hidden border-t border-slate-800 px-6 py-3 flex flex-col gap-1 text-sm">
        <a href="{{ route('activities.index') }}" class="nav-link {{ request()->routeIs('activities.*') ? 'active' : '' }}">
            <i class="fa-solid fa-bolt mr-1"></i>Activities
        </a>
        <a href="{{ route('groups.index') }}" class="nav-link {{ request()->routeIs('groups.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users mr-1"></i>Groups
        </a>
        <a href="{{ route('friends.index') }}" class="nav-link {{ request()->routeIs('friends.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-group mr-1"></i>Friends
            @if($pendingRequests ?? 0)<span class="badge-count">{{ $pendingRequests }}</span>@endif
        </a>
        <a href="{{ route('messages.index') }}" class="nav-link {{ request()->routeIs('messages.*') ? 'active' : '' }}">
            <i class="fa-solid fa-comment-dots mr-1"></i>Messages
            @if($unreadMessages ?? 0)<span class="badge-count">{{ $unreadMessages }}</span>@endif
        </a>
    </div>
</nav>

{{-- Script burger --}}
@endauth

<main class="max-w-6xl mx-auto px-6 py-8">
     @if(session('status'))
    <div id="flash-message" class="fixed bottom-6 right-6 z-[9999] flex items-center gap-2 px-5 py-3 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-sm shadow-lg">
        <i class="fa-solid fa-circle-check"></i>{{ session('status') }}
    </div>
    @endif
    @if($errors->any())
        <div class="mb-4 px-4 py-3 rounded-lg bg-rose-500/10 border border-rose-500/30 text-rose-300 text-sm">
            <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif
    @yield('content')
</main>
<script>
    // Burger menu
    const burgerBtn = document.getElementById('burger-btn');
    if (burgerBtn) {
        burgerBtn.addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    }

    // Flash message auto-dismiss
    const flashEl = document.getElementById('flash-message');
    if (flashEl) {
        setTimeout(() => {
            flashEl.style.transition = 'opacity 0.5s';
            flashEl.style.opacity = '0';
            setTimeout(() => flashEl.remove(), 500);
        }, 3000);
    }
</script>
</body>
</html>
