@extends('layouts.app')

@section('title', $project->name)
@section('page_title', 'Project Details')

@section('content')
    <div class="dashboard-content project-details-page">
        <div class="dashboard-banner">
            <div class="banner-text">
                <h1 class="banner-title">{{ $project->name }}</h1>
                <p class="banner-subtitle">Project details, responsible Users, and related Tickets.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">← Back to Projects</a>
        </div>

        <div class="project-summary-card">
            <div class="project-summary-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                </svg>
            </div>
            <div class="project-summary-content">
                <span class="summary-label">Project</span>
                <h2>{{ $project->name }}</h2>
                <p>{{ $project->descreption ?: 'No description added for this project.' }}</p>
                @if ($project->notes)
                    <p><strong>Notes:</strong> {{ $project->notes }}</p>
                @endif
            </div>
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary">Edit Project</a>
        </div>

        <div class="project-tabs-card">
            <div class="project-tabs" role="tablist" aria-label="Project information">
                <button type="button" class="project-tab is-active" data-project-tab="clients" role="tab" aria-selected="true">Client Details</button>
                <button type="button" class="project-tab" data-project-tab="tickets" role="tab" aria-selected="false">Tickets</button>
                <button type="button" class="project-tab" data-project-tab="project-users" role="tab" aria-selected="false">Project Users</button>
            </div>

            <div class="project-tab-panel is-active" data-project-panel="clients" role="tabpanel">
                <div class="tab-panel-heading">
                    <div>
                        <h2>Client Details</h2>
                        <p>Users responsible for this project.</p>
                    </div>
                    <span class="record-count">{{ $project->customerUsers->count() }} customers</span>
                </div>

                @forelse ($project->customerUsers as $user)
                    <div class="client-detail-row">
                        <span class="user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <div>
                            <strong>{{ $user->name }}</strong>
                            <span>{{ $user->email }}</span>
                        </div>
                    </div>
                @empty
                    <div class="empty-tab-state">No Users are assigned to this project yet.</div>
                @endforelse
            </div>

            <div class="project-tab-panel" data-project-panel="tickets" role="tabpanel" hidden>
                <div class="tab-panel-heading">
                    <div>
                        <h2>Project Tickets</h2>
                        <p>Tickets reported for this project.</p>
                    </div>
                    <a href="{{ route('tickets.create') }}" class="btn btn-primary btn-compact">New Ticket</a>
                </div>

                @forelse ($project->tickets as $ticket)
                    <div class="ticket-detail-row">
                        <div>
                            <strong>Ticket #{{ $ticket->id }}</strong>
                            @if ($ticket->prorety)
                                <span><span class="priority-badge priority-{{ $ticket->prorety }}">{{ ucfirst($ticket->prorety) }}</span></span>
                            @else
                                <span>No priority</span>
                            @endif
                        </div>
                        <div class="action-buttons">
                            <a href="{{ route('tickets.show', $ticket) }}" class="icon-action" title="Show ticket" aria-label="Show ticket">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="empty-tab-state">No Tickets have been created for this project yet.</div>
                @endforelse
            </div>

            <div class="project-tab-panel" data-project-panel="project-users" role="tabpanel" hidden>
                <div class="tab-panel-heading">
                    <div>
                        <h2>Project Users</h2>
                        <p>Users currently working on this Project.</p>
                    </div>
                    <a href="{{ route('projects.users.create', $project) }}" class="btn btn-primary btn-compact">+ Add User</a>
                </div>

                @forelse ($project->responsibleUsers as $user)
                    <div class="client-detail-row">
                        <span class="user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <div>
                            <strong>{{ $user->name }}</strong>
                            <span>{{ $user->email }}</span>
                        </div>
                        <a href="{{ route('users.show', $user) }}" class="icon-action" title="View user" aria-label="View {{ $user->name }}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </a>
                        <form action="{{ route('projects.users.destroy', [$project, $user]) }}" method="POST" onsubmit="return confirm('Remove this User from the project?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary btn-compact">Remove</button>
                        </form>
                    </div>
                @empty
                    <div class="empty-tab-state">No Users are assigned to this Project yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
