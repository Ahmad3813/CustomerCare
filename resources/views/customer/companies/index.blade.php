@extends('layouts.app')
@section('title', 'My Companies')
@section('page_title', 'My Companies')
@section('content')
    <div class="dashboard-content">
        <div class="dashboard-banner">
            <div class="banner-text">
                <h1 class="banner-title">My Companies</h1>
                <p class="banner-subtitle">Companies linked to your account.</p>
            </div>
        </div>
        <div class="table-panel">
            <div class="table-panel-header">
                <div><h2>Companies</h2><p>Your company contact information.</p></div>
                <span class="record-count">{{ $companies->total() }} companies</span>
            </div>
            <div class="table-responsive">
                <table class="data-table">
                    <thead><tr><th>Company</th><th>Location</th><th>Phone</th></tr></thead>
                    <tbody>
                        @forelse ($companies as $company)
                            <tr><td><strong>{{ $company->name }}</strong></td><td>{{ $company->location ?: '—' }}</td><td>{{ $company->phone ?: '—' }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="empty-table-state">No companies linked to your account yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($companies->hasPages())
            <div class="pagination-wrapper">{{ $companies->links() }}</div>
        @endif
    </div>
@endsection
