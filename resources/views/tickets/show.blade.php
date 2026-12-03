@extends('layouts.app')

@section('title', 'Ticket #'.$ticket->id)
@section('page_title', 'Ticket Details')

@section('content')
    <div class="dashboard-content project-details-page">
        <div class="dashboard-banner">
            <div class="banner-text">
                <h1 class="banner-title">Ticket #{{ $ticket->id }}</h1>
                <p class="banner-subtitle">Full details, attachments, and replies for this ticket.</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">← Back to Tickets</a>
        </div>

        <div class="project-summary-card">
            <div class="project-summary-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z"></path>
                </svg>
            </div>
            <div class="project-summary-content">
                <span class="summary-label">Project</span>
                <h2>{{ $ticket->project->name }}</h2>
                <p>Created {{ $ticket->created_at->format('M d, Y h:i A') }}</p>
            </div>
            <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-secondary">Edit Ticket</a>
        </div>

        <div class="table-panel ticket-show-panel">
            <div class="table-panel-header">
                <div>
                    <h2>Ticket Details</h2>
                    <p>Review the reported problem and its attachments.</p>
                </div>
                @if ($ticket->prorety)
                    <span class="priority-badge priority-{{ $ticket->prorety }}">{{ ucfirst($ticket->prorety) }}</span>
                @else
                    <span class="text-muted">No priority</span>
                @endif
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="summary-label">Project</span>
                    <strong>{{ $ticket->project->name }}</strong>
                </div>
                <div class="detail-item">
                    <span class="summary-label">Created</span>
                    <strong>{{ $ticket->created_at->format('M d, Y h:i A') }}</strong>
                </div>
                <div class="detail-item">
                    <span class="summary-label">Status</span>
                    <strong><span class="status-badge status-{{ $ticket->status }}">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</span></strong>
                </div>
                <div class="detail-item detail-item-full">
                    <span class="summary-label">Description</span>
                    <strong>{{ $ticket->description ?: 'No description added.' }}</strong>
                </div>
                <div class="detail-item">
                    <span class="summary-label">Screenshot</span>
                    @if ($ticket->screenshot)
                        <a href="{{ asset('storage/'.$ticket->screenshot) }}" target="_blank" rel="noopener" class="file-link">View screenshot</a>
                    @else
                        <span class="text-muted">No screenshot attached</span>
                    @endif
                </div>
                <div class="detail-item">
                    <span class="summary-label">File</span>
                    @if ($ticket->file)
                        <a href="{{ asset('storage/'.$ticket->file) }}" target="_blank" rel="noopener" class="file-link">Download file</a>
                    @else
                        <span class="text-muted">No file attached</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="table-panel ticket-show-panel">
            <div class="table-panel-header">
                <div>
                    <h2>Replies</h2>
                    <p>Responses related to this ticket.</p>
                </div>
                <span class="record-count">{{ $ticket->retickets->count() }} replies</span>
            </div>

            @forelse ($ticket->retickets as $reticket)
                <div class="ticket-detail-row">
                    <div>
                        <strong>{{ $reticket->user->name }}</strong>
                        <span>{{ $reticket->descreption }}</span>
                        @foreach ($reticket->attachments ?? [] as $index => $attachment)
                            <a href="{{ route('replies.attachments.download', [$reticket->id, $index]) }}">{{ $attachment['name'] }}</a>
                        @endforeach
                    </div>
                    <span class="text-muted">{{ $reticket->created_at->format('M d, Y h:i A') }}</span>
                </div>
            @empty
                <div class="empty-tab-state">No replies have been added yet.</div>
            @endforelse
        </div>

        @if ($ticket->status !== 'closed' && $ticket->project->users->contains('id', auth()->id()))
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="form-card ticket-show-panel">
                <div class="form-card-header">
                    <span class="form-card-icon">↩</span>
                    <div>
                        <h2>Reply to Ticket</h2>
                        <p>Add an employee reply to this customer ticket.</p>
                    </div>
                </div>
                <form action="{{ route('tickets.replies.store', $ticket) }}" method="POST">
                    @csrf
                    <div class="form-group form-group-full">
                        <label for="descreption" class="form-label">Reply</label>
                        <textarea id="descreption" name="descreption" class="form-input @error('descreption') is-invalid @enderror" rows="5" placeholder="Write your reply" required>{{ old('descreption') }}</textarea>
                        @error('descreption')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Send Reply</button>
                    </div>
                </form>
            </div>
        @elseif ($ticket->status === 'closed')
            <div class="alert alert-info ticket-show-panel">This ticket is closed and cannot receive new replies.</div>
        @endif
    </div>
@endsection
