@extends('layouts.app')
@section('title', 'Ticket #'.$ticket->id)
@section('page_title', 'Ticket Details')
@section('content')
<div class="dashboard-content customer-ticket-page">
    <div class="dashboard-banner customer-ticket-hero">
        <div class="banner-text"><span class="customer-eyebrow">Ticket #{{ $ticket->id }}</span><h1 class="banner-title">{{ $ticket->project->name }}</h1><p class="banner-subtitle">Track your request and follow the Project team's updates.</p></div>
        <div class="banner-actions"><span class="status-badge status-{{ $ticket->status }}">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</span><a href="{{ route('customer.tickets.index') }}" class="btn btn-secondary">← Back</a></div>
    </div>
    <div class="table-panel customer-ticket-overview">
        <div class="table-panel-header"><div><h2>Ticket Details</h2><p class="ticket-description">{{ $ticket->description ?: 'No description added.' }}</p></div></div>
        <div class="details-grid customer-details-grid">
            <div class="detail-item"><span class="summary-label">Project</span><strong>{{ $ticket->project->name }}</strong></div>
            <div class="detail-item"><span class="summary-label">Priority</span><strong>{{ $ticket->prorety ? ucfirst($ticket->prorety) : 'No priority' }}</strong></div>
            <div class="detail-item"><span class="summary-label">Screenshot</span>@if($ticket->screenshot)<a href="{{ asset('storage/'.$ticket->screenshot) }}" target="_blank" rel="noopener" class="file-link">View screenshot ↗</a>@else<strong class="muted-value">Not attached</strong>@endif</div>
            <div class="detail-item"><span class="summary-label">File</span>@if($ticket->file)<a href="{{ asset('storage/'.$ticket->file) }}" target="_blank" rel="noopener" class="file-link">Download file ↓</a>@else<strong class="muted-value">Not attached</strong>@endif</div>
        </div>
    </div>
    <div class="table-panel ticket-show-panel customer-replies-panel"><div class="table-panel-header"><div><h2>Employee Replies</h2><p>Responses from the Project team.</p></div><span class="reply-count">{{ $ticket->retickets->count() }} {{ str('reply')->plural($ticket->retickets->count()) }}</span></div><div class="reply-timeline">@forelse($ticket->retickets as $reply)<div class="reply-timeline-item"><div class="reply-avatar">{{ str($reply->user->name)->substr(0, 1)->upper() }}</div><div class="reply-bubble"><div class="reply-meta"><strong>{{ $reply->user->name }}</strong><time>{{ $reply->created_at->format('M d, Y · h:i A') }}</time></div><p>{{ $reply->descreption }}</p>@foreach($reply->attachments ?? [] as $index => $attachment)<p><a href="{{ route('replies.attachments.download', [$reply->id, $index]) }}">{{ $attachment['name'] }}</a></p>@endforeach</div></div>@empty<div class="empty-tab-state">No replies yet.</div>@endforelse</div></div>
    @if ($ticket->status !== 'closed')
        <div class="form-card ticket-show-panel customer-reply-form">
            <div class="form-card-header"><div><h2>Reply to Ticket</h2><p>Share an update or attach something that helps us investigate.</p></div></div>
            <form action="{{ route('tickets.replies.store', $ticket) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($errors->any())
                    <div class="alert alert-error" role="alert">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                @endif
                <div class="form-group form-group-full">
                    <label for="descreption" class="form-label">Your message</label>
                    <textarea id="descreption" name="descreption" class="form-input" rows="5" placeholder="Describe what's happening or share an update…" required>{{ old('descreption') }}</textarea>
                </div>
                <div class="reply-upload">
                    <div class="reply-upload-heading"><label for="attachments" class="form-label">Attachments <span>Optional</span></label></div>
                    <div class="reply-upload-box reply-upload-dark" data-reply-dropzone>
                        <span class="reply-upload-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4m-4 4 4-4 4 4M4 16v4h16v-4"/></svg></span>
                        <strong>Drop your file here</strong>
                        <p id="attachment-help">Photos and documents up to 10MB<br>Up to 5 files per reply</p>
                        <label class="reply-browse-button" for="attachments">Browse Files</label>
                        <input class="reply-file-input" type="file" id="attachments" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx,.xls,.xlsx,.zip,.txt" aria-describedby="attachment-help attachment-selection">
                    </div>
                    <ul id="attachment-selection" class="reply-file-list" aria-live="polite"></ul>
                </div>
                <div class="form-actions"><button class="btn btn-primary" type="submit">Send Reply <span aria-hidden="true">↗</span></button></div>
            </form>
        </div>
    @else
        <div class="alert alert-info ticket-show-panel">This ticket is closed and cannot receive new replies.</div>
    @endif
</div>
@endsection
