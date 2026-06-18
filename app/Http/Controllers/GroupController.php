<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMessage;
use App\Models\User;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $myGroups = $user->groups()->orderBy('name')->get();
        $discover = Group::whereDoesntHave('members', fn ($q) => $q->where('user_id', $user->id))
            ->withCount('members')->latest()->take(12)->get();
        return view('groups.index', compact('myGroups', 'discover'));
    }

    public function create()
    {
        return view('groups.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_private' => ['nullable', 'boolean'],
        ]);
        $data['creator_id'] = $request->user()->id;
        $data['is_private'] = $request->boolean('is_private');

        $group = Group::create($data);
        $group->members()->attach($request->user()->id, ['role' => 'admin']);

        return redirect()->route('groups.show', $group)->with('status', 'Group created.');
    }

    public function show(Group $group)
    {
        $group->load(['members', 'creator']);
        $messages = $group->messages()->with('user')->latest()->take(60)->get()->reverse();
        return view('groups.show', compact('group', 'messages'));
    }

    public function edit(Group $group)
    {
        return view('groups.edit', compact('group'));
    }

    public function update(Request $request, Group $group)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_private' => ['nullable', 'boolean'],
        ]);
        $data['is_private'] = $request->boolean('is_private');
        $group->update($data);
        return redirect()->route('groups.show', $group)->with('status', 'Group updated.');
    }

    public function destroy(Group $group)
    {
        $group->delete();
        return redirect()->route('groups.index')->with('status', 'Group deleted.');
    }

    public function join(Request $request, Group $group)
    {
        if ($group->hasMember($request->user())) {
            return back();
        }
        $group->members()->attach($request->user()->id, ['role' => 'member']);
        return back()->with('status', 'You joined the group.');
    }

    public function leave(Request $request, Group $group)
    {
        abort_if($group->creator_id === $request->user()->id, 422, 'Creator cannot leave their own group.');
        $group->members()->detach($request->user()->id);
        return redirect()->route('groups.index')->with('status', 'You left the group.');
    }

    public function removeMember(Group $group, User $user)
    {
        abort_if($group->creator_id === $user->id, 422);
        $group->members()->detach($user->id);
        return back()->with('status', 'Member removed.');
    }

    public function promote(Group $group, User $user)
    {
        $group->members()->updateExistingPivot($user->id, ['role' => 'admin']);
        return back()->with('status', $user->name.' is now an admin.');
    }

    public function demote(Group $group, User $user)
    {
        abort_if($group->creator_id === $user->id, 422);
        $group->members()->updateExistingPivot($user->id, ['role' => 'member']);
        return back()->with('status', $user->name.' is now a regular member.');
    }

    public function postMessage(Request $request, Group $group)
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        GroupMessage::create([
            'group_id' => $group->id,
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);
        return back();
    }

    public function deleteMessage(Group $group, GroupMessage $message)
    {
        $user = auth()->user();
        abort_unless($group->isAdmin($user) || $message->user_id === $user->id, 403);
        $message->delete();
        return back();
    }
}
