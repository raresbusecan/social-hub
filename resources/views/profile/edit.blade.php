@extends('layouts.app')
@section('title', 'Edit profile')
@section('content')
@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif
<div class="max-w-xl mx-auto card p-8">
    <h1 class="text-3xl font-extrabold mb-6">Edit your profile</h1>
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf @method('PATCH')

        {{-- Cover photo --}}
        <div>
            <label class="text-sm text-slate-400">Cover photo</label>
            <div class="mt-2 relative h-32 rounded-xl overflow-hidden bg-slate-800 border border-slate-700">
                <img src="{{ $user->coverUrl() }}" class="w-full h-full object-cover opacity-60" id="cover-preview">
                <label class="absolute inset-0 flex items-center justify-center cursor-pointer hover:bg-black/30 transition">
                    <span class="chip text-xs"><i class="fa-solid fa-camera mr-1"></i>Change cover</span>
                    <input type="file" name="cover_photo" accept="image/*" class="hidden" id="cover-input">
                </label>
            </div>
        </div>

        {{-- Avatar --}}
        <div>
            <label class="text-sm text-slate-400">Profile photo</label>
            <div class="flex items-center gap-4 mt-2">
                <img src="{{ $user->avatarUrl() }}" class="w-16 h-16 rounded-full border-2 border-slate-700" id="avatar-preview">
                <label class="chip text-sm cursor-pointer hover:bg-slate-800 transition">
                    <i class="fa-solid fa-camera mr-1"></i>Change photo
                    <input type="file" name="avatar" accept="image/*" class="hidden" id="avatar-input">
                </label>
            </div>
        </div>

        {{-- Name --}}
        <div>
            <label class="text-sm text-slate-400">Name</label>
            <input class="input mt-1" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        {{-- Location --}}
        <div>
            <label class="text-sm text-slate-400">Location</label>
            <input class="input mt-1" name="location" placeholder="e.g. Lisbon, Portugal" value="{{ old('location', $user->location) }}">
        </div>

        {{-- Website --}}
        <div>
            <label class="text-sm text-slate-400">Website</label>
            <input class="input mt-1" name="website" type="url" placeholder="https://yoursite.com" value="{{ old('website', $user->website) }}">
        </div>

        {{-- Birthday --}}
        <div>
            <label class="text-sm text-slate-400">Birthday</label>
            <input id="birthday-picker" class="input mt-1" name="birthday" 
                placeholder="Select your birthday..."
                value="{{ old('birthday', $user->birthday?->format('Y-m-d')) }}">
        </div>

        {{-- Interests --}}
        <div>
            <label class="text-sm text-slate-400">Interests</label>
            <div class="flex flex-wrap gap-2 mt-2" id="interests-container">
                @php $interests = old('interests', $user->interests ?? []); @endphp
                @foreach($interests as $interest)
                    <span class="chip cursor-pointer hover:border-red-400 hover:text-red-400 transition interest-tag">
                        {{ $interest }}
                        <i class="fa-solid fa-xmark ml-1 text-xs"></i>
                        <input type="hidden" name="interests[]" value="{{ $interest }}">
                    </span>
                @endforeach
            </div>
            <div class="flex gap-2 mt-2">
                <input id="interest-input" class="input text-sm" placeholder="Add interest (e.g. Hiking)">
                <button type="button" onclick="addInterest()"
                        class="btn-outline px-4 py-1.5 rounded-full text-sm whitespace-nowrap">
                    <i class="fa-solid fa-plus"></i>
                </button>
            </div>
        </div>

        {{-- Bio --}}
        <div>
            <label class="text-sm text-slate-400">Bio <span class="text-slate-600 text-xs">(max 500)</span></label>
            <textarea class="input mt-1" name="bio" rows="4" maxlength="500">{{ old('bio', $user->bio) }}</textarea>
        </div>

        <div class="flex gap-3 pt-2">
            <button class="btn-primary px-5 py-2.5 rounded-full font-semibold">Save changes</button>
            <a href="{{ route('profile.show', $user) }}" class="btn-outline px-5 py-2.5 rounded-full">Cancel</a>
        </div>
    </form>
</div>

<script>
// Preview avatar
document.getElementById('avatar-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) document.getElementById('avatar-preview').src = URL.createObjectURL(file);
});

// Preview cover
document.getElementById('cover-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) document.getElementById('cover-preview').src = URL.createObjectURL(file);
});

// Interests
function addInterest() {
    const input = document.getElementById('interest-input');
    const val = input.value.trim();
    if (!val) return;

    const container = document.getElementById('interests-container');
    const span = document.createElement('span');
    span.className = 'chip cursor-pointer hover:border-red-400 hover:text-red-400 transition interest-tag';
    span.innerHTML = `${val} <i class="fa-solid fa-xmark ml-1 text-xs"></i><input type="hidden" name="interests[]" value="${val}">`;
    span.addEventListener('click', () => span.remove());
    container.appendChild(span);
    input.value = '';
}

// Remove existing interests on click
document.querySelectorAll('.interest-tag').forEach(tag => {
    tag.addEventListener('click', () => tag.remove());
});

// Add interest on Enter
document.getElementById('interest-input').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); addInterest(); }
});

document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('birthday-picker');

    new Litepicker({
        element: input,
        format: 'YYYY-MM-DD',
        maxDate: new Date(),

        // super important UX improvement
        dropdowns: {
            minYear: 1940,
            maxYear: new Date().getFullYear(),
            months: true,
            years: true
        }
    });
});
</script>
@endsection