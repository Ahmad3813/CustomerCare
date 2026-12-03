@extends('layouts.app')

@section('title', 'Edit Reply')
@section('page_title', 'Edit Reply')

@section('content')
    <div class="dashboard-content">
        <div class="dashboard-banner"><div class="banner-text"><h1 class="banner-title">Edit Reply</h1><p class="banner-subtitle">Update the ticket reply and employee.</p></div><a href="{{ route('retickets.index') }}" class="btn btn-secondary">← Back to Replies</a></div>
        <div class="form-card">
            <div class="form-card-header"><span class="form-card-icon">↩</span><div><h2>Reply Details</h2><p>Update the response shown on the ticket.</p></div></div>
            <form action="{{ route('retickets.update', $reticket) }}" method="POST">
                @csrf @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label for="ticket_id" class="form-label">Ticket</label>
                        <select id="ticket_id" name="ticket_id" class="form-input @error('ticket_id') is-invalid @enderror">
                            @foreach ($tickets as $ticket)
                                <option value="{{ $ticket->id }}" {{ (string) old('ticket_id', $reticket->ticket_id) === (string) $ticket->id ? 'selected' : '' }}>{{ $ticket->project->name }} — #{{ $ticket->id }}</option>
                            @endforeach
                        </select>
                        @error('ticket_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="user_id" class="form-label">Employee</label>
                        <select id="user_id" name="user_id" class="form-input @error('user_id') is-invalid @enderror">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ (string) old('user_id', $reticket->user_id) === (string) $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error('user_id')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group form-group-full">
                        <label for="descreption" class="form-label">Reply</label>
                        <textarea id="descreption" name="descreption" class="form-input @error('descreption') is-invalid @enderror" rows="6">{{ old('descreption', $reticket->descreption) }}</textarea>
                        @error('descreption')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary">Update Reply</button><a href="{{ route('retickets.index') }}" class="btn btn-secondary">Cancel</a></div>
            </form>
        </div>
    </div>
@endsection
