@extends('layouts.app')

@section('title', 'Edit Project')
@section('page_title', 'Edit Project')

@section('content')
    <div class="dashboard-content">
        <div class="dashboard-banner">
            <div class="banner-text">
                <h1 class="banner-title">Edit Project</h1>
                <p class="banner-subtitle">Update details for <strong>{{ $project->name }}</strong>.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">← Back to Projects</a>
        </div>

        <div class="form-card">
            <div class="form-card-header">
                <span class="form-card-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9"></path>
                        <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                    </svg>
                </span>
                <div>
                    <h2>Project Details</h2>
                    <p>Update the project owner and description.</p>
                </div>
            </div>

            <form action="{{ route('projects.update', $project) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name" class="form-label">Project Name</label>
                        <input type="text" id="name" name="name" class="form-input @error('name') is-invalid @enderror" value="{{ old('name', $project->name) }}" autofocus>
                        @error('name')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-input @error('status') is-invalid @enderror">
                            @foreach (['active' => 'Active', 'pending' => 'Pending', 'completed' => 'Completed', 'rejected' => 'Rejected'] as $value => $label)
                                <option value="{{ $value }}" {{ old('status', $project->status) === $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="user_ids" class="form-label">Assigned Customers</label>
                        <select id="user_ids" name="user_ids[]" class="form-input project-users-select @error('user_ids') is-invalid @enderror" multiple size="4">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ in_array($user->id, old('user_ids', $selectedUserIds)) ? 'selected' : '' }}>{{ $user->name }} — {{ $user->email }}{{ $user->uuid ? ' — '.$user->uuid : '' }}</option>
                            @endforeach
                        </select>
                        <span class="file-help">Select one or more Customer accounts. Each option shows the name, email, and UUID.</span>
                        @error('user_ids')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="descreption" class="form-label">Description</label>
                        <textarea id="descreption" name="descreption" class="form-input @error('descreption') is-invalid @enderror" rows="5">{{ old('descreption', $project->descreption) }}</textarea>
                        @error('descreption')<span class="form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea id="notes" name="notes" class="form-input @error('notes') is-invalid @enderror" rows="4">{{ old('notes', $project->notes) }}</textarea>
                        @error('notes')<span class="form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Project</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
