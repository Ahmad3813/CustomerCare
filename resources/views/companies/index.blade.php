@extends('layouts.app')
@section('title', 'Companies')
@section('page_title', 'Companies')
@section('content')
<div class="dashboard-content">
    <div class="dashboard-banner"><div class="banner-text"><h1 class="banner-title">Companies</h1><p class="banner-subtitle">Manage customer companies.</p></div><a href="{{ route('companies.create') }}" class="btn btn-primary">+ New Company</a></div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="table-panel"><div class="table-panel-header"><div><h2>All Companies</h2><p>Company contact information and projects.</p></div><span class="record-count">{{ $companies->total() }} companies</span></div>
        <div class="table-responsive"><table class="data-table"><thead><tr><th>#</th><th>Company</th><th>Location</th><th>Phone</th><th>Projects</th><th>Actions</th></tr></thead><tbody>
        @forelse($companies as $company)<tr><td>{{ $companies->firstItem() + $loop->index }}</td><td><strong>{{ $company->name }}</strong></td><td>{{ $company->location ?: '—' }}</td><td>{{ $company->phone ?: '—' }}</td><td>{{ $company->projects_count }}</td><td><div class="action-buttons"><a class="icon-action" href="{{ route('companies.edit', $company) }}" title="Edit company">✎</a><form method="POST" action="{{ route('companies.destroy', $company) }}" onsubmit="return confirm('Delete this company?')">@csrf @method('DELETE')<button class="icon-action icon-action-danger" title="Delete company">⌫</button></form></div></td></tr>@empty<tr><td colspan="6" class="empty-table-state">No companies found.</td></tr>@endforelse
        </tbody></table></div></div>
    @if($companies->hasPages())<div class="pagination-wrapper">{{ $companies->links() }}</div>@endif
</div>
@endsection
