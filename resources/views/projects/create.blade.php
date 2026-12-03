@extends('layouts.app')

@section('title', 'Create Project')
@section('page_title', 'Create Project')

@section('content')
    <div class="dashboard-content">
        <div class="dashboard-banner">
            <div class="banner-text">
                <h1 class="banner-title">Create New Project</h1>
                <p class="banner-subtitle">Add a project and assign it to a user.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">← Back to Projects</a>
        </div>

        <div class="form-card">
            <div class="form-card-header">
                <span class="form-card-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                    </svg>
                </span>
                <div>
                    <h2>Project Details</h2>
                    <p>Enter the project information and assign an owner.</p>
                </div>
            </div>

            <form action="{{ route('projects.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name" class="form-label">Project Name</label>
                        <input type="text" id="name" name="name" class="form-input @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Website redesign" autofocus>
                        @error('name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-input @error('status') is-invalid @enderror">
                            @foreach (['active' => 'Active', 'pending' => 'Pending', 'completed' => 'Completed', 'rejected' => 'Rejected'] as $value => $label)
                                <option value="{{ $value }}" {{ old('status', 'active') === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="user_ids" class="form-label">Assigned Customers</label>
                        <select id="user_ids" name="user_ids[]" class="form-input project-users-select @error('user_ids') is-invalid @enderror" multiple size="4">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ in_array($user->id, old('user_ids', [])) ? 'selected' : '' }}>{{ $user->name }} — {{ $user->email }}{{ $user->uuid ? ' — '.$user->uuid : '' }}</option>
                            @endforeach
                        </select>
                        <span class="file-help">Select one or more Customer accounts. Each option shows the name, email, and UUID.</span>
                        @error('user_ids')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="descreption" class="form-label">Description</label>
                        <textarea id="descreption" name="descreption" class="form-input @error('descreption') is-invalid @enderror" rows="5" placeholder="Describe the project">{{ old('descreption') }}</textarea>
                        @error('descreption')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea id="notes" name="notes" class="form-input @error('notes') is-invalid @enderror" rows="4" placeholder="Add internal project notes">{{ old('notes') }}</textarea>
                        @error('notes')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Create Project</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
