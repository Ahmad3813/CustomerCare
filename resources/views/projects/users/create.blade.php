@extends('layouts.app')

@section('title', 'Assign User')
@section('page_title', 'Assign User')

@section('content')
    <div class="dashboard-content">
        <div class="dashboard-banner"><div class="banner-text"><h1 class="banner-title">Assign User</h1><p class="banner-subtitle">Assign a responsible User to {{ $project->name }}.</p></div><a href="{{ route('projects.users.index', $project) }}" class="btn btn-secondary">← Back to Users</a></div>
        <div class="form-card">
            <div class="form-card-header"><span class="form-card-icon">👤</span><div><h2>User Assignment</h2><p>Select a responsible User to add to this Project.</p></div></div>
            <form action="{{ route('projects.users.store', $project) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="user_id" class="form-label">User</label>
                    <select id="user_id" name="user_id" class="form-input @error('user_id') is-invalid @enderror">
                        <option value="">— Select a User —</option>
                        @foreach ($users as $user)<option value="{{ $user->id }}" {{ (string) old('user_id') === (string) $user->id ? 'selected' : '' }}>{{ $user->name }} — {{ $user->email }}</option>@endforeach
                    </select>
                    @error('user_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-actions"><button type="submit" class="btn btn-primary">Assign User</button><a href="{{ route('projects.users.index', $project) }}" class="btn btn-secondary">Cancel</a></div>
            </form>
        </div>
    </div>
@endsection
