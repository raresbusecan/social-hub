<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityComment;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        \App\Services\ActivityFinalizationService::updateStatuses();

        $query = Activity::with(['creator', 'category', 'confirmations'])->withCount(['participants as approved_count' => function ($q) {
            $q->where('status', 'approved');
        }])->latest();

        if ($request->query('view') === 'archive') {
            $query->whereIn('status', ['auto_finalized', 'admin_review', 'expired']);
        } else {
            $query->whereIn('status', ['pending_participants', 'active', 'pending_confirmation']);
        }

        if ($cat = $request->query('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $cat));
        }
        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $activities = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        return view('activities.index', compact('activities', 'categories'));
    }

    public function create()
    {
        return view('activities.create', ['categories' => Category::orderBy('name')->get()]);
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:200'],
            'max_participants' => ['required', 'integer', 'min:2', 'max:500'],
            'starts_at' => ['nullable', 'date', 'after:now'],
        ]);
        $data['creator_id'] = $request->user()->id;
        $data['status'] = 'pending_participants';

        $activity = Activity::create($data);
        $activity->participants()->attach($request->user()->id, ['status' => 'approved']);
        
        \App\Models\ActivityConfirmation::create([
            'activity_id' => $activity->id,
            'user_id' => $request->user()->id,
            'confirmation_status' => 'pending',
        ]);

        return redirect()->route('activities.show', $activity)->with('status', 'Activity created.');
    }

    public function show(Activity $activity)
    {
        \App\Services\ActivityFinalizationService::updateStatuses();
        $activity->load(['creator', 'category', 'participants', 'comments.user', 'confirmations']);
        return view('activities.show', compact('activity'));
    }

    public function edit(Activity $activity)
    {
        return view('activities.edit', [
            'activity' => $activity,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Activity $activity)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:200'],
            'max_participants' => ['required', 'integer', 'min:2', 'max:500'],
            'starts_at' => ['nullable', 'date'],
        ]);
        $activity->update($data);
        return redirect()->route('activities.show', $activity)->with('status', 'Activity updated.');
    }

    public function destroy(Activity $activity)
    {
        abort_if(auth()->id() !== $activity->creator_id, 403, 'Doar creatorul poate șterge această activitate.');
        $activity->delete();
        return redirect()->route('activities.index')->with('status', 'Activity deleted.');
    }

    public function join(Request $request, Activity $activity)
    {
        try {
            \App\Services\ActivityService::join($activity, $request->user());
            return back()->with('status', 'You joined the activity.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }

    public function confirmCompletion(Request $request, Activity $activity)
    {
        $status = $request->validate(['status' => 'required|in:completed,not_completed'])['status'];
        try {
            \App\Services\ActivityFinalizationService::confirmCompletion($activity, $request->user(), $status);
            return back()->with('status', 'Your confirmation has been recorded.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }

    public function leave(Request $request, Activity $activity)
    {
        try {
            \App\Services\ActivityService::leave($activity, $request->user());
            return back()->with('status', 'You left the activity.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }

    public function removeParticipant(Activity $activity, User $user)
    {
        abort_if($activity->creator_id === $user->id, 422);
        $activity->participants()->detach($user->id);
        return back()->with('status', 'Participant removed.');
    }

    public function storeComment(Request $request, Activity $activity)
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:1000']]);
        ActivityComment::create([
            'activity_id' => $activity->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);
        return back();
    }

    public function destroyComment(Activity $activity, ActivityComment $comment)
    {
        $user = auth()->user();
        abort_unless($activity->isAdmin($user) || $comment->user_id === $user->id, 403);
        $comment->delete();
        return back()->with('status', 'Comment removed.');
    }
}
