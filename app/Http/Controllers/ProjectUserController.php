<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Project $project): View
    {
        $project->load('responsibleUsers');

        return view('projects.users.index', compact('project'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Project $project): View
    {
        $project->load('responsibleUsers');
        $assignedUserIds = $project->responsibleUsers->modelKeys();
        $users = User::query()
            ->whereDoesntHave('roles', fn ($query) => $query->whereRaw('LOWER(name) = ?', ['customer']))
            ->whereNotIn('id', $assignedUserIds)
            ->orderBy('name')
            ->get();

        return view('projects.users.create', compact('project', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $customerExists = User::query()
            ->whereKey($validated['user_id'])
            ->whereDoesntHave('roles', fn ($query) => $query->whereRaw('LOWER(name) = ?', ['customer']))
            ->exists();

        if (! $customerExists) {
            return back()->withInput()->withErrors(['user_id' => 'Please select a responsible User.']);
        }

        $project->responsibleUsers()->syncWithoutDetaching([$validated['user_id']]);

        return redirect()->route('projects.users.index', $project)
            ->with('success', 'User assigned successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function destroy(Project $project, User $user): RedirectResponse
    {
        $project->responsibleUsers()->detach($user);

        return redirect()->route('projects.users.index', $project)
            ->with('success', 'User removed from the project.');
    }
}
