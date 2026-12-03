@extends('layouts.app')

@section('title', 'Edit Ticket')
@section('page_title', 'Edit Ticket')

@section('content')
    <div class="dashboard-content">
        <div class="dashboard-banner">
            <div class="banner-text">
                <h1 class="banner-title">Edit Ticket</h1>
                <p class="banner-subtitle">Update the project, priority, or attachments.</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">← Back to Tickets</a>
        </div>

        <div class="form-card">
            <div class="form-card-header">
                <span class="form-card-icon">🎫</span>
                <div>
                    <h2>Ticket Details</h2>
                    <p>Replace attachments only when you choose a new file.</p>
                </div>
            </div>

            <form action="{{ route('tickets.update', $ticket) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label for="project_id" class="form-label">Project</label>
                        <select id="project_id" name="project_id" class="form-input @error('project_id') is-invalid @enderror">
                            @foreach ($projects as $project)
                                <option value="{{ $project->id }}" {{ (string) old('project_id', $ticket->project_id) === (string) $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
                            @endforeach
                        </select>
                        @error('project_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="prorety" class="form-label">Priority <span class="optional-label">(optional)</span></label>
                        <select id="prorety" name="prorety" class="form-input @error('prorety') is-invalid @enderror">
                            <option value="">— Select priority —</option>
                            @foreach (['urgent', 'normal', 'high', 'medium', 'low'] as $priority)
                                <option value="{{ $priority }}" {{ old('prorety', $ticket->prorety) === $priority ? 'selected' : '' }}>{{ ucfirst($priority) }}</option>
                            @endforeach
                        </select>
                        @error('prorety')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-input @error('status') is-invalid @enderror">
                            @foreach (['open' => 'Open', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $value => $label)
                                <option value="{{ $value }}" {{ old('status', $ticket->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description" name="description" rows="5" class="form-input @error('description') is-invalid @enderror" placeholder="Describe the problem">{{ old('description', $ticket->description) }}</textarea>
                        @error('description')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="screenshot" class="form-label">Screenshot <span class="optional-label">(optional)</span></label>
                        <input type="file" id="screenshot" name="screenshot" accept="image/jpeg,image/png,image/webp" class="form-input @error('screenshot') is-invalid @enderror">
                        @if ($ticket->screenshot)<span class="file-help">Current screenshot is attached.</span>@endif
                        @error('screenshot')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="file" class="form-label">File <span class="optional-label">(optional)</span></label>
                        <input type="file" id="file" name="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip,.txt" class="form-input @error('file') is-invalid @enderror">
                        @if ($ticket->file)<span class="file-help">Current file is attached.</span>@endif
                        @error('file')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Ticket</button>
                    <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
