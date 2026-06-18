@extends('layouts.app')
@section('title', 'Edit group')
@section('content')
<div class="max-w-xl mx-auto card p-8">
    <h1 class="text-3xl font-extrabold mb-6">Edit group</h1>
    <form method="POST" action="{{ route('groups.update', $group) }}" class="space-y-4">@csrf @method('PATCH')
        <div><label class="text-sm">Name</label><input class="input" name="name" value="{{ old('name', $group->name) }}" required></div>
        <div><label class="text-sm">Description</label><textarea class="input" name="description" rows="4">{{ old('description', $group->description) }}</textarea></div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_private" value="1" {{ $group->is_private?'checked':'' }}> Private</label>
        <div class="flex gap-3">
            <button class="btn-primary px-5 py-2.5 rounded-full font-semibold">Save</button>
            <a href="{{ route('groups.show', $group) }}" class="btn-outline px-5 py-2.5 rounded-full font-semibold">Cancel</a>
            <form method="POST" action="{{ route('groups.destroy', $group) }}" class="ml-auto" onsubmit="return confirm('Delete group?')">@csrf @method('DELETE')
                <button class="btn-outline px-4 py-2 rounded-full text-rose-300 text-sm"><i class="fa-solid fa-trash mr-1"></i>Delete group</button>
            </form>
        </div>
    </form>
</div>
@endsection
