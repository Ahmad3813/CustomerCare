@extends('layouts.app')
@section('title', 'My Projects')
@section('page_title', 'My Projects')
@section('content')
<div class="dashboard-content"><div class="dashboard-banner"><div class="banner-text"><h1 class="banner-title">My Projects</h1><p class="banner-subtitle">Projects assigned to your account.</p></div></div><div class="table-panel"><div class="table-panel-header"><div><h2>Projects</h2><p>View project information and related Tickets.</p></div></div><div class="project-cards-grid">@forelse($projects as $project)<a href="{{ route('customer.projects.show', $project) }}" class="project-card-link"><strong>{{ $project->name }}</strong><span class="status-badge status-{{ $project->status }}">{{ str_replace('_', ' ', ucfirst($project->status)) }}</span><span>{{ $project->tickets_count }} tickets</span></a>@empty<div class="empty-tab-state">No projects assigned yet.</div>@endforelse</div></div>@if($projects->hasPages())<div class="pagination-wrapper">{{ $projects->links() }}</div>@endif</div>
@endsection
