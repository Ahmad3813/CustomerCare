@extends('layouts.app')

@section('title', 'Project Users')
@section('page_title', 'Project Users')

@section('content')
    <div class="dashboard-content">
        <div class="dashboard-banner">
            <div class="banner-text"><h1 class="banner-title">Project Users</h1><p class="banner-subtitle">Manage responsible Users for {{ $project->name }}.</p></div>
            <a href="{{ route('projects.users.create', $project) }}" class="btn btn-primary">+ Assign User</a>
        </div>
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        <div class="table-panel">
            <div class="table-panel-header"><div><h2>{{ $project->name }}</h2><p>Responsible Users assigned to this Project.</p></div><a href="{{ route('projects.show', $project) }}" class="btn btn-secondary btn-compact">← Back to Project</a></div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead><tr><th>#</th><th>User</th><th>Email</th><th>Actions</th></tr></thead>
                    <tbody>
                        @forelse ($project->users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><div class="user-cell"><span class="user-avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><strong>{{ $user->name }}</strong></div></td>
                                <td class="text-muted">{{ $user->email }}</td>
                                <td><form action="{{ route('projects.users.destroy', [$project, $user]) }}" method="POST" onsubmit="return confirm('Remove this User from the project?')">@csrf @method('DELETE')<button type="submit" class="btn btn-secondary btn-compact">Remove</button></form></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-table-state">No Users are assigned yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
