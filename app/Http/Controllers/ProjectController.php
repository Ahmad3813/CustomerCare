<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $projects = Project::with([
            'responsibleUsers',
            'customerUsers',
        ])->latest()->paginate(10);

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $users = User::query()
            ->whereHas('roles', fn ($query) => $query->whereRaw('LOWER(name) = ?', ['customer']))
            ->orderBy('name')
            ->get();

        return view('projects.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['integer', 'distinct', 'exists:users,id'],
            'descreption' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:active,pending,completed,rejected'],
        ]);

        if (
            User::query()
                ->whereIn('id', $validated['user_ids'])
                ->whereHas('roles', fn ($query) => $query->whereRaw('LOWER(name) = ?', ['customer']))
                ->count() !== count($validated['user_ids'])
        ) {
            return back()
                ->withInput()
                ->withErrors(['user_ids' => 'Please select Customers only.']);
        }

        $project = Project::create([
            'name' => $validated['name'],
            'user_id' => $validated['user_ids'][0],
            'descreption' => $validated['descreption'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => $validated['status'],
        ]);
        $project->users()->sync($validated['user_ids']);

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified project.
     */
    public function show(Project $project): View
    {
        $project->load(['customerUsers', 'responsibleUsers', 'tickets']);

        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project): View
    {
        $users = User::query()
            ->whereHas('roles', fn ($query) => $query->whereRaw('LOWER(name) = ?', ['customer']))
            ->orderBy('name')
            ->get();
        $selectedUserIds = $project->customerUsers()->pluck('users.id')->all();

        if ($selectedUserIds === [] && $project->user_id !== null) {
            $selectedUserIds = [$project->user_id];
        }

        return view('projects.edit', compact('project', 'users', 'selectedUserIds'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['integer', 'distinct', 'exists:users,id'],
            'descreption' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:active,pending,completed,rejected'],
        ]);

        if (
            User::query()
                ->whereIn('id', $validated['user_ids'])
                ->whereHas('roles', fn ($query) => $query->whereRaw('LOWER(name) = ?', ['customer']))
                ->count() !== count($validated['user_ids'])
        ) {
            return back()
                ->withInput()
                ->withErrors(['user_ids' => 'Please select Customers only.']);
        }

        $project->update([
            'name' => $validated['name'],
            'user_id' => $validated['user_ids'][0],
            'descreption' => $validated['descreption'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'status' => $validated['status'],
        ]);
        $currentCustomerUserIds = $project->customerUsers()->pluck('users.id');
        $usersToRemove = $currentCustomerUserIds->diff($validated['user_ids']);

        if ($usersToRemove->isNotEmpty()) {
            $project->users()->detach($usersToRemove->all());
        }

        $project->users()->syncWithoutDetaching($validated['user_ids']);

        return redirect()->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
