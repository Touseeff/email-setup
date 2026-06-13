<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="{{ url('/dashboard') }}" class="logo logo-dark">
            <span class="logo-sm">
                <span class="fw-bold text-primary fs-20">CE</span>
            </span>
            <span class="logo-lg">
                <span class="fw-bold fs-17" style="color: #405189; letter-spacing: 1px;">ColdEmail</span>
            </span>
        </a>
        <a href="{{ url('/dashboard') }}" class="logo logo-light">
            <span class="logo-sm">
                <span class="fw-bold text-white fs-20">CE</span>
            </span>
            <span class="logo-lg">
                <span class="fw-bold text-white fs-17" style="letter-spacing: 1px;">ColdEmail</span>
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <!-- SIDEBAR USER -->
    <div class="dropdown sidebar-user m-1 rounded">
        <button type="button" class="btn material-shadow-none" id="sidebar-user-dropdown" data-bs-toggle="dropdown">
            <span class="d-flex align-items-center gap-2">
                <img class="rounded header-profile-user" src="{{ asset('assets/images/users/avatar-1.jpg') }}" alt="Avatar">
                <span class="text-start">
                    <span class="d-block fw-medium sidebar-user-name-text">{{ Auth::check() ? Auth::user()->name : 'Guest' }}</span>
                    <span class="d-block fs-14 sidebar-user-name-sub-text">
                        <i class="ri ri-circle-fill fs-10 text-success align-baseline"></i>
                        <span class="align-middle">Admin</span>
                    </span>
                </span>
            </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end">
            <a class="dropdown-item" href="{{ url('/settings') }}"><i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> Settings</a>
            <div class="dropdown-divider"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> Logout</button>
            </form>
        </div>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">
            <div id="two-column-menu"></div>
            <ul class="navbar-nav" id="navbar-nav">

                <li class="menu-title"><span>Menu</span></li>

                <!-- Dashboard -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->is('dashboard*') || request()->is('/') ? 'active' : '' }}" href="{{ url('/dashboard') }}">
                        <i class="ri-dashboard-2-line"></i> <span>Dashboard</span>
                    </a>
                </li>

                <!-- Campaigns -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->is('campaigns*') ? '' : 'collapsed' }}" href="#sidebarCampaigns" data-bs-toggle="collapse" role="button" aria-expanded="{{ request()->is('campaigns*') ? 'true' : 'false' }}" aria-controls="sidebarCampaigns">
                        <i class="ri-mail-send-line"></i> <span>Campaigns</span>
                    </a>
                    <div class="collapse menu-dropdown {{ request()->is('campaigns*') ? 'show' : '' }}" id="sidebarCampaigns">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ url('/campaigns') }}" class="nav-link {{ request()->is('campaigns') ? 'active' : '' }}">All Campaigns</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('/campaigns/create') }}" class="nav-link {{ request()->is('campaigns/create') ? 'active' : '' }}">Create Campaign</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Contacts -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->is('contacts*') ? '' : 'collapsed' }}" href="#sidebarContacts" data-bs-toggle="collapse" role="button" aria-expanded="{{ request()->is('contacts*') ? 'true' : 'false' }}" aria-controls="sidebarContacts">
                        <i class="ri-contacts-line"></i> <span>Contacts</span>
                    </a>
                    <div class="collapse menu-dropdown {{ request()->is('contacts*') ? 'show' : '' }}" id="sidebarContacts">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <a href="{{ url('/contacts') }}" class="nav-link {{ request()->is('contacts') ? 'active' : '' }}">All Contacts</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('/contacts/import') }}" class="nav-link {{ request()->is('contacts/import') ? 'active' : '' }}">Import CSV</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- Templates -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->is('templates*') ? 'active' : '' }}" href="{{ url('/templates') }}">
                        <i class="ri-file-text-line"></i> <span>Templates</span>
                    </a>
                </li>

                <li class="menu-title"><span>Infrastructure</span></li>

                <!-- Domains & Senders -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->is('domains*') ? 'active' : '' }}" href="{{ url('/domains') }}">
                        <i class="ri-global-line"></i> <span>Domains & Senders</span>
                    </a>
                </li>

                <!-- Warm-up Status -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->is('warmup*') ? 'active' : '' }}" href="{{ url('/warmup') }}">
                        <i class="ri-fire-line"></i> <span>Warm-up Status</span>
                    </a>
                </li>

                <!-- Monitor / Health -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->is('monitor*') ? 'active' : '' }}" href="{{ url('/monitor') }}">
                        <i class="ri-shield-check-line"></i> <span>Monitor / Health</span>
                    </a>
                </li>

                <!-- Send Logs -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->is('send-logs*') ? 'active' : '' }}" href="{{ url('/send-logs') }}">
                        <i class="ri-history-line"></i> <span>Send Logs</span>
                    </a>
                </li>

                <li class="menu-title"><span>System</span></li>

                <!-- Settings -->
                <li class="nav-item">
                    <a class="nav-link menu-link {{ request()->is('settings*') ? 'active' : '' }}" href="{{ url('/settings') }}">
                        <i class="ri-settings-2-line"></i> <span>Settings</span>
                    </a>
                </li>

            </ul>
        </div>
    </div>

    <div class="sidebar-background"></div>
</div>
<div class="vertical-overlay"></div>
