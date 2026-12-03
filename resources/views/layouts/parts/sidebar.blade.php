{{-- Exact Sidebar Navigation from Light Dribbble Reference (Robin Holesinsky) --}}
<aside class="sidebar" id="sidebar" aria-label="Main Navigation">
    {{-- Floating Collapse/Expand Toggle Button --}}
    <button 
        type="button" 
        id="sidebarToggle" 
        class="sidebar-edge-toggle" 
        aria-label="Collapse sidebar" 
        aria-expanded="true"
    >
        <svg class="toggle-icon" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
        </svg>
    </button>

    {{-- Top Section: Logo --}}
    <div class="sidebar-header">
        <a href="{{ url('/') }}" class="brand-logo" aria-label="Home">
            <div class="brand-sparkle-icon">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2C12 7.523 7.523 12 2 12C7.523 12 12 16.477 12 22C12 16.477 16.477 12 22 12C16.477 12 12 7.523 12 2Z"/>
                </svg>
            </div>
        </a>
    </div>

    {{-- Search Bar --}}
    <div class="sidebar-search">
        <div class="search-box" data-tooltip="Search (⌘S)">
            <span class="search-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </span>
            <input type="text" class="search-input" placeholder="Search" aria-label="Search" readonly>
            <div class="search-shortcuts">
                <kbd class="shortcut-key">⌘</kbd>
                <kbd class="shortcut-key">S</kbd>
            </div>
        </div>
    </div>

    {{-- Navigation Scrollable Area --}}
    <div class="sidebar-menu-wrapper">
        {{-- SECTION: MAIN --}}
        <div class="menu-section">
            <span class="section-heading">MAIN</span>
            <ul class="nav-tree">
                @php
                    $isCustomer = auth()->check() && auth()->user()->getRoleNames()->contains(fn (string $role): bool => strtolower($role) === 'customer');
                @endphp
                @if ($isCustomer)
                    <li class="nav-tree-item {{ request()->routeIs('customer.companies.*') ? 'active-parent' : '' }}"><a href="{{ route('customer.companies.index') }}" class="nav-row" data-tooltip="My Companies"><span class="row-icon">▥</span><span class="row-text">My Companies</span></a></li>
                    <li class="nav-tree-item {{ request()->routeIs('customer.dashboard') ? 'active-parent' : '' }}"><a href="{{ route('customer.dashboard') }}" class="nav-row" data-tooltip="Dashboard"><span class="row-icon">⌂</span><span class="row-text">Dashboard</span></a></li>
                    <li class="nav-tree-item {{ request()->routeIs('customer.projects.*') ? 'active-parent' : '' }}"><a href="{{ route('customer.projects.index') }}" class="nav-row" data-tooltip="My Projects"><span class="row-icon">▱</span><span class="row-text">My Projects</span></a></li>
                    <li class="nav-tree-item {{ request()->routeIs('customer.tickets.*') ? 'active-parent' : '' }}"><a href="{{ route('customer.tickets.index') }}" class="nav-row" data-tooltip="My Tickets"><span class="row-icon">□</span><span class="row-text">My Tickets</span></a></li>
                @else
                {{-- Dashboard with Submenu Tree --}}
                <li class="nav-tree-item active-parent" id="dashboardTreeItem">
                    <a href="{{ route('dashboard') }}" class="nav-row" data-tooltip="Dashboard">
                        <span class="row-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                                <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                                <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                                <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                            </svg>
                        </span>
                        <span class="row-text">Dashboard</span>
                    </a>
                </li>

                {{-- Users --}}
                <li class="nav-tree-item {{ request()->routeIs('users.*') ? 'active-parent' : '' }}">
                    <a href="{{ route('users.index') }}" class="nav-row" data-tooltip="Users">
                        <span class="row-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <span class="row-text">Users</span>
                    </a>
                </li>

                {{-- Role --}}
                <li class="nav-tree-item {{ request()->routeIs('roles.*') ? 'active-parent' : '' }}">
                    <a href="{{ route('roles.index') }}" class="nav-row" data-tooltip="Role">
                        <span class="row-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <span class="row-text">Role</span>
                    </a>
                </li>

                {{-- Projects --}}
                <li class="nav-tree-item {{ request()->routeIs('projects.*') ? 'active-parent' : '' }}">
                    <a href="{{ route('projects.index') }}" class="nav-row" data-tooltip="Projects">
                        <span class="row-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </span>
                        <span class="row-text">Projects</span>
                    </a>
                </li>

                {{-- Tickets --}}
                <li class="nav-tree-item {{ request()->routeIs('tickets.*') ? 'active-parent' : '' }}">
                    <a href="{{ route('tickets.index') }}" class="nav-row" data-tooltip="Tickets">
                        <span class="row-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </span>
                        <span class="row-text">Tickets</span>
                    </a>
                </li>

                {{-- Ticket Replies --}}
                <li class="nav-tree-item {{ request()->routeIs('retickets.*') ? 'active-parent' : '' }}">
                    <a href="{{ route('retickets.index') }}" class="nav-row" data-tooltip="Ticket Replies">
                        <span class="row-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                <polyline points="9 11 12 14 17 9"></polyline>
                            </svg>
                        </span>
                        <span class="row-text">Ticket Replies</span>
                    </a>
                </li>

                @endif
            </ul>
        </div>
    </div>

    {{-- Bottom Profile Card --}}
    <div class="sidebar-bottom">
        <div class="profile-card" data-tooltip="{{ auth()->user()?->name }} ({{ ucfirst(auth()->user()?->roles->first()?->name ?? 'User') }})">
            <span class="profile-initial" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()?->name ?? 'U', 0, 1)) }}</span>
            <div class="profile-info">
                <span class="profile-name">{{ auth()->user()?->name }}</span>
                <span class="profile-role">{{ ucfirst(auth()->user()?->roles->first()?->name ?? 'User') }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="profile-logout-button" aria-label="Logout" title="Logout">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>
