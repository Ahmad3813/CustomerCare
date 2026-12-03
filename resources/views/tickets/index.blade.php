@extends('layouts.app')

@section('title', 'Tickets Management')
@section('page_title', 'Tickets')

@section('content')
    <div class="dashboard-content">
        <div class="dashboard-banner">
            <div class="banner-text">
                <h1 class="banner-title">Tickets Management</h1>
                <p class="banner-subtitle">Track customer problems and their attached files.</p>
            </div>
            <a href="{{ route('tickets.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                New Ticket
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-panel">
            <div class="table-panel-header">
                <div>
                    <h2>All Tickets</h2>
                    <p>Review project issues and supporting files.</p>
                </div>
                <span class="record-count">{{ $tickets->total() }} tickets</span>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Project</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Screenshot</th>
                            <th>File</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tickets as $ticket)
                            <tr>
                                <td>{{ $tickets->firstItem() + $loop->index }}</td>
                                <td><strong>{{ $ticket->project?->name ?? 'Project unavailable' }}</strong></td>
                                <td>
                                    @if ($ticket->prorety)
                                        <span class="priority-badge priority-{{ $ticket->prorety }}">{{ ucfirst($ticket->prorety) }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td><span class="status-badge status-{{ $ticket->status }}">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</span></td>
                                <td>
                                    @if ($ticket->screenshot)
                                        <a href="{{ asset('storage/'.$ticket->screenshot) }}" target="_blank" rel="noopener" class="file-link">View image</a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($ticket->file)
                                        <a href="{{ asset('storage/'.$ticket->file) }}" target="_blank" rel="noopener" class="file-link">Download</a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $ticket->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('retickets.create', ['ticket_id' => $ticket->id]) }}" class="icon-action" aria-label="Reply to ticket" title="Reply to ticket">↩</a>
                                        <a href="{{ route('tickets.show', $ticket) }}" class="icon-action" aria-label="Show ticket" title="Show ticket">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                        </a>
                                        <a href="{{ route('tickets.edit', $ticket) }}" class="icon-action" aria-label="Edit ticket" title="Edit ticket">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                            </svg>
                                        </a>
                                        <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this ticket?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-action icon-action-danger" aria-label="Delete ticket" title="Delete ticket">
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
                                    No tickets found. <a href="{{ route('tickets.create') }}">Create the first one</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($tickets->hasPages())
            <div class="pagination-wrapper">{{ $tickets->links() }}</div>
        @endif
    </div>
@endsection
