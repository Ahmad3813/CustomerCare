@extends('layouts.app')
@section('title', 'Customer Dashboard')
@section('page_title', 'Customer Dashboard')
@section('content')
<div class="dashboard-content customer-dashboard">
    <div class="customer-hero">
        <div><span class="customer-eyebrow">CUSTOMER WORKSPACE</span><h1>Welcome back, {{ auth()->user()->name }}</h1><p>Keep track of your projects, report problems, and follow every response.</p></div>
        <a href="{{ route('customer.tickets.create') }}" class="btn btn-primary">+ New Ticket</a>
    </div>
    <div class="customer-stat-grid">
        <div class="customer-stat-card"><span class="stat-title">My Projects</span><strong>{{ $projects->count() }}</strong><span>Assigned to you</span></div>
        <div class="customer-stat-card"><span class="stat-title">All Tickets</span><strong>{{ $ticketStats['total'] }}</strong><span>Your ticket history</span></div>
        <div class="customer-stat-card"><span class="stat-title">In Progress</span><strong>{{ $ticketStats['open'] }}</strong><span>Needs attention</span></div>
        <div class="customer-stat-card"><span class="stat-title">Resolved</span><strong>{{ $ticketStats['resolved'] }}</strong><span>Completed support</span></div>
    </div>
    <div class="customer-dashboard-grid">
        <div class="table-panel"><div class="table-panel-header"><div><h2>My Projects</h2><p>Projects assigned to your account.</p></div><a href="{{ route('customer.projects.index') }}" class="btn btn-secondary btn-compact">View All</a></div><div class="project-cards-grid">@forelse($projects as $project)<a href="{{ route('customer.projects.show', $project) }}" class="project-card-link"><strong>{{ $project->name }}</strong><span class="status-badge status-{{ $project->status }}">{{ str_replace('_', ' ', ucfirst($project->status)) }}</span><span>{{ $project->tickets_count }} tickets</span></a>@empty<div class="empty-tab-state">No projects assigned yet.</div>@endforelse</div></div>
        <div class="table-panel"><div class="table-panel-header"><div><h2>Recent Tickets</h2><p>Latest updates from your projects.</p></div><a href="{{ route('customer.tickets.index') }}" class="btn btn-secondary btn-compact">View All</a></div>@forelse($tickets as $ticket)<a href="{{ route('customer.tickets.show', $ticket) }}" class="customer-ticket-row"><span class="customer-ticket-id">#{{ $ticket->id }}</span><span class="customer-ticket-content"><strong>{{ $ticket->project->name }}</strong><span>{{ str($ticket->description ?: 'No description')->limit(48) }}</span></span><span class="status-badge status-{{ $ticket->status }}">{{ str_replace('_', ' ', ucfirst($ticket->status)) }}</span></a>@empty<div class="empty-tab-state">No tickets created yet.</div>@endforelse</div>
    </div>
</div>
@endsection
