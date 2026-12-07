@php
    $user = auth()->user();
    $isAdmin = $user && $user->role === 'admin';
    $activeWorkspace = !$isAdmin ? ($user->workspace ?? 'web_dev') : session('active_workspace', 'web_dev');
    $isMarketing = $activeWorkspace === 'digital_marketing';
@endphp

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<aside class="crm-sidebar" id="crmSidebar">
    <div class="sb-brand">
        <div class="sb-brand-left">
            <div class="sb-logo"
                style="width: auto; height: 44px; padding: 0; background: transparent; border: none; box-shadow: none; border-radius: 0; display: flex; align-items: center;">
                <img src="{{ asset('images/logo.png') }}" alt="Rockliz Logo"
                    style="height: 44px; width: auto; object-fit: contain; display: block;">
            </div>
            <div>
                <div class="sb-brand-name">ROCKLIZ</div>
                <span class="sb-brand-sub">SOLUTION </span>
            </div>
        </div>
        <button type="button" class="sb-close-mobile" id="sbCloseMobile"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <div class="sb-ws-wrap">
        <button class="sb-ws-btn" type="button" id="sbWsBtn" @if(!$isAdmin) style="cursor: default;" @endif>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="sb-ws-badge"
                    style="width: auto; height: 32px; background: transparent; padding: 0; border-radius: 0;">
                    <img src="{{ asset('images/logo.png') }}" alt="Workspace Logo"
                        style="height: 32px; width: auto; object-fit: contain; display: block;">
                </span>
                <div>
                    <div style="font-size: 13px; font-weight: 700;">
                        {{ $isMarketing ? 'Digital Marketing' : 'Web Development' }}</div>
                    <div style="font-size: 10.5px; color: #93C5FD;">
                        {{ $isMarketing ? 'Ads, SEO & Social' : 'Web Dev Operations' }}</div>
                </div>
            </div>
            <i class="fa-solid {{ $isAdmin ? 'fa-up-down' : 'fa-lock' }}" style="font-size: 11px; color: #93C5FD;"></i>
        </button>

        @if($isAdmin)
            <div class="sb-ws-menu" id="sbWsMenu">
                <a href="{{ route('workspace.switch', 'web_dev') }}"
                    class="sb-ws-option {{ !$isMarketing ? 'active' : '' }}">
                    <span>Web Development</span>
                    @if(!$isMarketing) <i class="fa-solid fa-check"></i> @endif
                </a>
                <a href="{{ route('workspace.switch', 'digital_marketing') }}"
                    class="sb-ws-option {{ $isMarketing ? 'active' : '' }}">
                    <span>Digital Marketing</span>
                    @if($isMarketing) <i class="fa-solid fa-check"></i> @endif
                </a>
            </div>
        @endif
    </div>

    <span class="sb-label">OVERVIEW</span>
    <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-table-columns"></i><span>Dashboard</span>
    </a>

    <span class="sb-label">{{ $isMarketing ? 'MARKETING HUB' : 'WORKSPACE' }}</span>
    <a href="{{ route('projects.index') }}"
        class="sidebar-item {{ request()->routeIs('projects.index') ? 'active' : '' }}">
        <i class="fa-solid {{ $isMarketing ? 'fa-bullhorn' : 'fa-folder-open' }}"></i>
        <span>{{ $isMarketing ? 'Campaigns' : 'Projects' }}</span>
    </a>
    <a href="{{ route('projects.completed') }}"
        class="sidebar-item {{ request()->routeIs('projects.completed') ? 'active' : '' }}">
        <i class="fa-solid fa-trophy"></i>
        <span>{{ $isMarketing ? 'Completed Campaigns' : 'Completed Projects' }}</span>
    </a>
    <a href="{{ route('tasks.index') }}" class="sidebar-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
        <i class="fa-solid fa-list-check"></i>
        <span>{{ $isMarketing ? 'Marketing Tasks' : 'Tasks' }}</span>
    </a>
    <a href="{{ route('attendance.index') }}"
        class="sidebar-item {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
        <i class="fa-solid fa-calendar-check"></i><span>Attendance</span>
    </a>

    @if($isAdmin)
        <a href="{{ route('employees.index') }}"
            class="sidebar-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i><span>Employees</span>
        </a>
        <a href="{{ route('clients.index') }}" class="sidebar-item {{ request()->routeIs('clients.*') ? 'active' : '' }}">
            <i class="fa-regular fa-building"></i><span>Clients</span>
        </a>
        <a href="{{ route('leads.index') }}" class="sidebar-item {{ request()->routeIs('leads.*') ? 'active' : '' }}">
            <i class="fa-solid fa-bullseye"></i><span>Leads</span>
        </a>
        <span class="sb-label">FINANCE</span>
        <a href="{{ route('payments.index') }}" class="sidebar-item {{ request()->routeIs('payments.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-invoice-dollar"></i><span>Billing & Invoices</span>
        </a>
    @endif

    <span class="sb-label">ACCOUNT</span>
    <a href="{{ route('profile.edit') }}" class="sidebar-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <i class="fa-solid fa-user-gear"></i><span>Profile & Security</span>
    </a>
</aside>