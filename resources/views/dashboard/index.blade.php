@extends('layouts.app')

@section('title', 'Dashboard Overview')
@section('page_title', 'Dashboard')

@section('content')
    <div class="dashboard-content">
        {{-- Welcome Banner --}}
        <div class="dashboard-banner">
            <div class="banner-text">
                <h1 class="banner-title">Welcome back, {{ auth()->user()->name }}! 👋</h1>
                <p class="banner-subtitle">Here is what is happening with your projects today.</p>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-title">Total Users</span>
                    <span class="stat-icon stat-icon-blue">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </span>
                </div>
                <div class="stat-value">{{ number_format($totalUsers) }}</div>
                <div class="stat-footer">
                    <span class="stat-badge neutral">Live</span>
                    <span class="stat-period">registered users</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-title">Customers</span>
                    <span class="stat-icon stat-icon-green">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="m16 11 2 2 4-4"></path>
                        </svg>
                    </span>
                </div>
                <div class="stat-value">{{ number_format($totalCustomers) }}</div>
                <div class="stat-footer">
                    <span class="stat-badge neutral">Customers</span>
                    <span class="stat-period">registered customers</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-title">Active Projects</span>
                    <span class="stat-icon stat-icon-purple">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                        </svg>
                    </span>
                </div>
                <div class="stat-value">{{ number_format($activeProjects) }}</div>
                <div class="stat-footer">
                    <span class="stat-badge neutral">Active</span>
                    <span class="stat-period">current projects</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-title">Tickets</span>
                    <span class="stat-icon stat-icon-orange">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                    </span>
                </div>
                <div class="stat-value">{{ number_format($totalTickets) }}</div>
                <div class="stat-footer">
                    <span class="stat-badge neutral">Total</span>
                    <span class="stat-period">all tickets</span>
                </div>
            </div>
        </div>
    </div>
@endsection

