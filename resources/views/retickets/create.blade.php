@extends('layouts.app')

@section('title', 'Create Reply')
@section('page_title', 'Create Reply')

@section('content')
    <div class="dashboard-content">
        <div class="dashboard-banner"><div class="banner-text"><h1 class="banner-title">Create Reply</h1><p class="banner-subtitle">Add an employee reply to a customer ticket.</p></div><a href="{{ route('retickets.index') }}" class="btn btn-secondary">← Back to Replies</a></div>
        <div class="form-card">
            <div class="form-card-header"><span class="form-card-icon">↩</span><div><h2>Reply Details</h2><p>Select the ticket and employee, then write the reply.</p></div></div>
            <form action="{{ route('retickets.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="ticket_id" class="form-label">Ticket</label>
                        <select id="ticket_id" name="ticket_id" class="form-input @error('ticket_id') is-invalid @enderror">
                            <option value="">— Select a ticket —</option>
                            @foreach ($tickets as $ticket)
                                <option value="{{ $ticket->id }}" {{ (string) old('ticket_id', $selectedTicketId) === (string) $ticket->id ? 'selected' : '' }}>{{ optional($ticket->project)->name ?? 'Project unavailable' }}{{ optional(optional($ticket->project)->company)->name ? ' — '.optional(optional($ticket->project)->company)->name : '' }} — #{{ $ticket->id }}</option>
                            @endforeach
                        </select>
                        @error('ticket_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="user_id" class="form-label">Employee</label>
                        <select id="user_id" name="user_id" class="form-input @error('user_id') is-invalid @enderror">
                            <option value="">— Select an employee —</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ (string) old('user_id') === (string) $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error('user_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group form-group-full">
                        <label for="descreption" class="form-label">Reply</label>
                        <textarea id="descreption" name="descreption" class="form-input @error('descreption') is-invalid @enderror" rows="6" placeholder="Write the employee reply">{{ old('descreption') }}</textarea>
                        @error('descreption')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary">Create Reply</button><a href="{{ route('retickets.index') }}" class="btn btn-secondary">Cancel</a></div>
            </form>
        </div>
    </div>
@endsection
