@extends('layouts.app')

@section('title', 'Projects Management')
@section('page_title', 'Projects')

@section('content')
    <div class="dashboard-content">
        <div class="dashboard-banner">
            <div class="banner-text">
                <h1 class="banner-title">Projects Management</h1>
                <p class="banner-subtitle">Create, assign, and manage all projects.</p>
            </div>
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                New Project
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-panel">
            <div class="table-panel-header">
                <div>
                    <h2>All Projects</h2>
                    <p>Track project ownership and descriptions.</p>
                </div>
                <span class="record-count">{{ $projects->total() }} projects</span>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Assigned Customers</th>
                            <th>Description</th>
                            <th>Notes</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $project)
                            <tr>
                                <td>{{ $projects->firstItem() + $loop->index }}</td>
                                <td><strong>{{ $project->name }}</strong></td>
                                <td><span class="status-badge status-{{ $project->status }}">{{ str_replace('_', ' ', ucfirst($project->status)) }}</span></td>
                                <td>
                                    <div class="project-users-list">
                                        @forelse ($project->customerUsers as $user)
                                            <span class="role-badge customer-badge">
                                                <span class="customer-badge-dot"></span>
                                                {{ $user->name }}
                                            </span>
                                        @empty
                                            <span class="assigned-empty">No customer assigned</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="text-muted project-description">{{ $project->descreption ?: '—' }}</td>
                                <td class="text-muted project-description">{{ $project->notes ?: '—' }}</td>
                                <td>{{ $project->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('projects.show', $project) }}" class="icon-action" aria-label="View {{ $project->name }}" title="View project">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                        <a href="{{ route('projects.edit', $project) }}" class="icon-action" aria-label="Edit {{ $project->name }}" title="Edit project">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                            </svg>
                                        </a>
                                        <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete {{ $project->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-action icon-action-danger" aria-label="Delete {{ $project->name }}" title="Delete project">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6l-1 14H6L5 6m3 0V4h8v2"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty-table-state">
                                    No projects found. <a href="{{ route('projects.create') }}">Create the first one</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($projects->hasPages())
            <div class="pagination-wrapper">{{ $projects->links() }}</div>
        @endif
    </div>
@endsection
