@extends('layouts.app')
@section('title', $user->name)
@section('content')

{{-- Hero Cover --}}
<div class="relative -mx-6 -mt-8 mb-0">
    <div class="h-48 md:h-64 w-full bg-gradient-to-br from-slate-800 to-slate-900 overflow-hidden">
        <img src="{{ $user->coverUrl() }}"
             class="w-full h-full object-cover opacity-60 cursor-pointer"
             onclick="openLightbox('{{ $user->coverUrl() }}', '{{ $user->name }}', 'Cover photo')">
    </div>

    {{-- Avatar suprapus --}}
    <div class="absolute -bottom-12 left-6 md:left-10">
        <img src="{{ $user->avatarUrl() }}"
             class="w-24 h-24 rounded-full border-4 border-slate-900 shadow-xl cursor-pointer"
             onclick="openLightbox('{{ $user->avatarUrl() }}', '{{ $user->name }}', 'Profile photo')">
    </div>

    {{-- Butoane actiune (dreapta) --}}
    <div class="absolute bottom-4 right-6 flex gap-2">
        @if($user->id === auth()->id())
            <a href="{{ route('profile.edit') }}"
               class="btn-outline px-4 py-1.5 rounded-full text-sm">
                <i class="fa-solid fa-pen mr-1"></i>Edit profile
            </a>
        @elseif($isFriend)
            <a href="{{ route('messages.show', $user) }}"
               class="btn-primary px-4 py-1.5 rounded-full text-sm font-semibold">
                <i class="fa-solid fa-comment-dots mr-1"></i>Message
            </a>
            <form method="POST" action="{{ route('friends.remove', $user) }}"
                  onsubmit="return confirm('Remove friend?')">
                @csrf @method('DELETE')
                <button class="btn-outline px-4 py-1.5 rounded-full text-sm">
                    <i class="fa-solid fa-user-minus mr-1"></i>Unfriend
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('friends.request', $user) }}">@csrf
                <button class="btn-primary px-4 py-1.5 rounded-full text-sm font-semibold">
                    <i class="fa-solid fa-user-plus mr-1"></i>Add friend
                </button>
            </form>
        @endif
    </div>
</div>


{{-- Info + Stats --}}
<div class="mt-16 grid lg:grid-cols-3 gap-6">

    {{-- Coloana stanga: info --}}
    <div class="space-y-4">
        <div class="card p-5">
            <h1 class="text-2xl font-extrabold">{{ $user->name }}</h1>

            @if($user->bio)
                <p class="text-slate-300 text-sm mt-2">{{ $user->bio }}</p>
            @endif

            <div class="mt-4 space-y-2 text-sm text-slate-400">
                @if($user->location)
                    <div><i class="fa-solid fa-location-dot mr-2 text-yellow-300/70"></i>{{ $user->location }}</div>
                @endif
                @if($user->age())
                    <div><i class="fa-solid fa-cake-candles mr-2 text-yellow-300/70"></i>{{ $user->age() }} years old</div>
                @endif
                @if($user->website)
                    <div>
                        <i class="fa-solid fa-link mr-2 text-yellow-300/70"></i>
                        <a href="{{ $user->website }}" target="_blank"
                           class="text-yellow-300 hover:underline truncate">
                            {{ parse_url($user->website, PHP_URL_HOST) }}
                        </a>
                    </div>
                @endif
                <div><i class="fa-solid fa-calendar mr-2 text-yellow-300/70"></i>Joined {{ $user->created_at->format('M Y') }}</div>
            </div>

            {{-- Interests --}}
            @if($user->interests && count($user->interests))
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($user->interests as $interest)
                        <span class="chip text-xs">{{ $interest }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Stats --}}
        <div class="card p-5">
            <h3 class="font-bold text-sm text-slate-400 uppercase tracking-wider mb-3">Stats</h3>
            <div class="grid grid-cols-2 gap-3">
                <div class="text-center p-3 bg-slate-800/60 rounded-xl">
                    <div class="text-2xl font-extrabold accent">{{ $stats['activities_created'] }}</div>
                    <div class="text-xs text-slate-400 mt-0.5">Created</div>
                </div>
                <div class="text-center p-3 bg-slate-800/60 rounded-xl">
                    <div class="text-2xl font-extrabold accent">{{ $stats['activities_joined'] }}</div>
                    <div class="text-xs text-slate-400 mt-0.5">Joined</div>
                </div>
                <div class="text-center p-3 bg-slate-800/60 rounded-xl">
                    <div class="text-2xl font-extrabold accent">{{ $stats['friends'] }}</div>
                    <div class="text-xs text-slate-400 mt-0.5">Friends</div>
                </div>
                <div class="text-center p-3 bg-slate-800/60 rounded-xl">
                    <div class="text-2xl font-extrabold accent">{{ $stats['groups'] }}</div>
                    <div class="text-xs text-slate-400 mt-0.5">Groups</div>
                </div>
            </div>
        </div>

        {{-- Friends --}}
        @if($friendsList->count())
        <div class="card p-5">
            <h3 class="font-bold mb-3">Friends <span class="text-slate-500 font-normal text-sm">({{ $friendsList->count() }})</span></h3>
            <div class="grid grid-cols-4 gap-2">
                @foreach($friendsList->take(8) as $f)
                <a href="{{ route('profile.show', $f) }}" class="text-center group">
                    <img src="{{ $f->avatarUrl() }}"
                         class="w-12 h-12 rounded-full mx-auto group-hover:ring-2 ring-yellow-300/50 transition">
                    <div class="text-xs mt-1 truncate text-slate-400">{{ explode(' ', $f->name)[0] }}</div>
                </a>
                @endforeach
            </div>
            @if($friendsList->count() > 8)
                <p class="text-xs text-slate-500 mt-2 text-center">+{{ $friendsList->count() - 8 }} more</p>
            @endif
        </div>
        @endif
    </div>

    {{-- Coloana dreapta: activitati + grupuri --}}
    <div class="lg:col-span-2 space-y-6">

        {{-- Activități Active --}}
        <div class="card p-5">
            <h3 class="font-bold mb-4 flex items-center justify-between">
                <span>
                    <i class="fa-solid fa-bolt mr-1 accent"></i>
                    Active Activities
                </span>
                <span class="text-slate-500 font-normal text-xs bg-slate-800 px-2.5 py-0.5 rounded-full">{{ $activeActivities->count() }}</span>
            </h3>
            @forelse($activeActivities as $a)
                <a href="{{ route('activities.show', $a) }}"
                   class="flex items-center justify-between py-3 border-b border-slate-800 last:border-0 hover:pl-1 transition-all">
                    <div>
                        <div class="font-semibold text-sm flex items-center gap-1.5">
                            {{ $a->title }}
                            @if($a->status === 'pending_participants')
                                <span class="text-[9px] bg-blue-500/20 text-blue-400 px-1.5 py-0.5 rounded font-medium">Recruiting</span>
                            @elseif($a->status === 'active')
                                <span class="text-[9px] bg-green-500/20 text-green-400 px-1.5 py-0.5 rounded font-medium">Active</span>
                            @elseif($a->status === 'pending_confirmation')
                                <span class="text-[9px] bg-yellow-500/20 text-yellow-400 px-1.5 py-0.5 rounded font-medium">Voting</span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            <i class="fa-solid fa-location-dot mr-1"></i>{{ Str::limit($a->location, 35) }}
                            · {{ $a->starts_at->format('d M, H:i') }}
                        </div>
                    </div>
                    <span class="chip text-xs" style="color:{{ $a->category->color }}">
                        <i class="fa-solid {{ $a->category->icon }}"></i>{{ $a->category->name }}
                    </span>
                </a>
            @empty
                <p class="text-slate-500 text-sm">No active activities.</p>
            @endforelse
        </div>

        {{-- Arhivă Activități --}}
        <div class="card p-5">
            <h3 class="font-bold mb-4 flex items-center justify-between">
                <span>
                    <i class="fa-solid fa-box-archive mr-1 accent"></i>
                    Archive & History
                </span>
                <span class="text-slate-500 font-normal text-xs bg-slate-800 px-2.5 py-0.5 rounded-full">{{ $archiveActivities->count() }}</span>
            </h3>
            @forelse($archiveActivities as $a)
                <a href="{{ route('activities.show', $a) }}"
                   class="flex items-center justify-between py-3 border-b border-slate-800 last:border-0 hover:pl-1 transition-all">
                    <div>
                        <div class="font-semibold text-sm flex items-center gap-1.5">
                            {{ $a->title }}
                            @if($a->status === 'auto_finalized')
                                <span class="text-[9px] bg-emerald-500/20 text-emerald-450 px-1.5 py-0.5 rounded font-bold">✓ Done</span>
                            @elseif($a->status === 'admin_review')
                                <span class="text-[9px] bg-orange-500/20 text-orange-450 px-1.5 py-0.5 rounded font-bold">👨‍⚖️ Review</span>
                            @elseif($a->status === 'expired')
                                <span class="text-[9px] bg-slate-700/40 text-slate-450 px-1.5 py-0.5 rounded font-medium">Expired</span>
                            @endif
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            <i class="fa-solid fa-location-dot mr-1"></i>{{ Str::limit($a->location, 35) }}
                            · {{ $a->starts_at->format('d M Y') }}
                        </div>
                    </div>
                    <span class="chip text-xs" style="color:{{ $a->category->color }}">
                        <i class="fa-solid {{ $a->category->icon }}"></i>{{ $a->category->name }}
                    </span>
                </a>
            @empty
                <p class="text-slate-500 text-sm">No archived activities.</p>
            @endforelse
        </div>

        {{-- Photos --}}
        <div class="card p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold">
                    <i class="fa-solid fa-images mr-1 accent"></i>
                    Photos
                    <span class="text-slate-500 font-normal text-sm">({{ $photos->count() }})</span>
                </h3>
                @if($user->id === auth()->id())
                    <button onclick="document.getElementById('upload-modal').classList.remove('hidden')"
                            class="btn-outline px-3 py-1 rounded-full text-xs">
                        <i class="fa-solid fa-plus mr-1"></i>Add photos
                    </button>
                @endif
            </div>

            @if($photos->isEmpty())
                <p class="text-slate-500 text-sm">No photos yet.</p>
            @else
                <div class="grid grid-cols-3 gap-2">
                    @foreach($photos as $photo)
                        <div class="relative group aspect-square">
                            <img src="{{ $photo->url() }}"
                                class="w-full h-full object-cover rounded-xl cursor-pointer"
                                onclick="openLightbox('{{ $photo->url() }}', '{{ $photo->caption }}', '{{ $photo->activity->title }}')">
                            @if($user->id === auth()->id())
                                <form method="POST" action="{{ route('photos.destroy', $photo) }}"
                                    class="absolute top-1 right-1 opacity-0 group-hover:opacity-100 transition"
                                    onsubmit="return confirm('Delete photo?')">
                                    @csrf @method('DELETE')
                                    <button class="w-6 h-6 bg-black/70 rounded-full text-white text-xs hover:bg-red-500 transition">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </form>
                            @endif
                            @if($photo->caption)
                                <div class="absolute bottom-0 inset-x-0 bg-black/60 text-xs text-white p-1.5 rounded-b-xl opacity-0 group-hover:opacity-100 transition truncate">
                                    {{ $photo->caption }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Upload Modal --}}
        @if($user->id === auth()->id())
        <div id="upload-modal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">
            <div class="card p-6 w-full max-w-md">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-lg">Add photos</h3>
                    <button onclick="document.getElementById('upload-modal').classList.add('hidden')"
                            class="text-slate-400 hover:text-white">
                        <i class="fa-solid fa-xmark text-xl"></i>
                    </button>
                </div>
                <form method="POST" action="{{ route('photos.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="text-sm text-slate-400">Activity</label>
                        <select name="activity_id" class="input mt-1" required>
                            <option value="">Select an activity...</option>
                            @foreach(auth()->user()->joinedActivities as $a)
                                <option value="{{ $a->id }}">{{ $a->title }}</option>
                            @endforeach
                            @foreach(auth()->user()->activities as $a)
                                <option value="{{ $a->id }}">{{ $a->title }} (yours)</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm text-slate-400">Photos</label>
                        <input type="file" name="photos[]" accept="image/*" multiple required
                            class="mt-1 text-sm text-slate-400 w-full">
                    </div>
                    <div>
                        <label class="text-sm text-slate-400">Caption <span class="text-slate-600">(optional)</span></label>
                        <input class="input mt-1" name="caption" placeholder="What happened here?" maxlength="200">
                    </div>
                    <div class="flex gap-3">
                        <button class="btn-primary px-5 py-2 rounded-full font-semibold">Upload</button>
                        <button type="button"
                                onclick="document.getElementById('upload-modal').classList.add('hidden')"
                                class="btn-outline px-5 py-2 rounded-full">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        {{-- Lightbox --}}
        <div id="lightbox" class="hidden fixed inset-0 bg-black/90 z-50 flex items-center justify-center p-4"
            onclick="document.getElementById('lightbox').classList.add('hidden')">
            <div class="max-w-3xl w-full text-center">
                <img id="lightbox-img" src="" class="max-h-[80vh] mx-auto rounded-xl object-contain">
                <div class="mt-3">
                    <p id="lightbox-caption" class="text-white text-sm"></p>
                    <p id="lightbox-activity" class="text-slate-400 text-xs mt-1"></p>
                </div>
            </div>
        </div>

        {{-- Grupuri --}}
        @if($user->groups->count())
        <div class="card p-5">
            <h3 class="font-bold mb-4">
                <i class="fa-solid fa-users mr-1 accent"></i>
                Groups
                <span class="text-slate-500 font-normal text-sm">({{ $user->groups->count() }})</span>
            </h3>
            <div class="grid sm:grid-cols-2 gap-3">
                @foreach($user->groups as $g)
                <a href="{{ route('groups.show', $g) }}"
                   class="flex items-center gap-3 p-3 bg-slate-800/50 rounded-xl hover:bg-slate-800 transition">
                    <div class="w-10 h-10 rounded-lg bg-slate-700 flex items-center justify-center text-yellow-300">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-sm">{{ $g->name }}</div>
                        <div class="text-xs text-slate-500 capitalize">{{ $g->pivot->role }}</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>
<script>
        function openLightbox(url, caption, activity) {
            document.getElementById('lightbox-img').src = url;
            document.getElementById('lightbox-caption').textContent = caption || '';
            document.getElementById('lightbox-activity').textContent = activity ? '📍 ' + activity : '';
            document.getElementById('lightbox').classList.remove('hidden');
        }
</script>
@endsection