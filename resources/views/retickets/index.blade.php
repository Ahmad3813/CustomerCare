@extends('layouts.app')

@section('title', 'Ticket Replies')
@section('page_title', 'Ticket Replies')

@section('content')
    <div class="dashboard-content">
        <div class="dashboard-banner">
            <div class="banner-text">
                <h1 class="banner-title">Ticket Replies</h1>
                <p class="banner-subtitle">See which employee replied and what they said.</p>
            </div>
            <a href="{{ route('retickets.create') }}" class="btn btn-primary">+ New Reply</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-panel">
            <div class="table-panel-header">
                <div>
                    <h2>All Replies</h2>
                    <p>Review ticket conversations and responsible employees.</p>
                </div>
                <span class="record-count">{{ $retickets->total() }} replies</span>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr><th>#</th><th>Ticket</th><th>Company</th><th>Employee</th><th>Reply</th><th>Created</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($retickets as $reticket)
                            <tr>
                                <td>{{ $retickets->firstItem() + $loop->index }}</td>
                                <td><strong>{{ optional(optional($reticket->ticket)->project)->name ?? 'Project unavailable' }}</strong></td>
                                <td>{{ optional(optional(optional($reticket->ticket)->project)->company)->name ?? '—' }}</td>
                                <td><span class="role-badge">{{ $reticket->user->name }}</span></td>
                                <td class="project-description">{{ $reticket->descreption }}</td>
                                <td>{{ $reticket->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        @if ($reticket->ticket)
                                            <a href="{{ route('retickets.create', ['ticket_id' => $reticket->ticket->id]) }}" class="icon-action" aria-label="Reply to ticket" title="Reply to ticket">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="m3 11 18-8-8 18-2-7-8-3Z"></path>
                                                    <path d="m11 13 5-5"></path>
                                                </svg>
                                            </a>
                                        @endif
                                        <a href="{{ route('retickets.edit', $reticket) }}" class="icon-action" aria-label="Edit reply" title="Edit reply">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                            </svg>
                                        </a>
                                        <form action="{{ route('retickets.destroy', $reticket) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this reply?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="icon-action icon-action-danger" aria-label="Delete reply" title="Delete reply">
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
                            <tr><td colspan="7" class="empty-table-state">No replies found. <a href="{{ route('retickets.create') }}">Create the first one</a>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($retickets->hasPages())
            <div class="pagination-wrapper">{{ $retickets->links() }}</div>
        @endif
    </div>
@endsection
