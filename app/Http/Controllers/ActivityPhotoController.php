<?php

namespace App\Http\Controllers;

use App\Models\ActivityPhoto;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityPhotoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'photos.*' => ['required', 'image', 'max:4096'],
            'activity_id' => ['required', 'exists:activities,id'],
            'caption' => ['nullable', 'string', 'max:200'],
        ]);

        foreach ($request->file('photos') as $file) {
            ActivityPhoto::create([
                'user_id'     => auth()->id(),
                'activity_id' => $request->activity_id,
                'caption'     => $request->caption,
                'path'        => $file->store('activity-photos', 'public'),
            ]);
        }

        return back()->with('status', 'Photos uploaded!');
    }

    public function destroy(ActivityPhoto $photo)
    {
        abort_if($photo->user_id !== auth()->id(), 403);
        Storage::disk('public')->delete($photo->path);
        $photo->delete();
        return back()->with('status', 'Photo deleted.');
    }
}