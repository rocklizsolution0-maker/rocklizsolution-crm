<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rockliz Solution Digital CRM</title>

    <!-- Custom Brand Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Core Layout CSS Files -->
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/topbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notifications.css') }}">

    <!-- Page-Specific CSS -->
    @stack('styles')
</head>

<body>

    @include('layouts.sidebar')

    <div class="crm-main">
        <header class="crm-topbar">
            <div class="topbar-left" style="flex-grow: 1;">
                <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" title="Menu">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div class="search-box-wrap">
                    <div class="rk-search-field">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="globalSearchInput" placeholder="Search projects, tasks, clients, team..."
                            autocomplete="off">
                    </div>
                    <div id="globalSearchResults"></div>
                </div>
            </div>

            <div class="topbar-right">
                @php
                    try {
                        $hasNotifTable = \Illuminate\Support\Facades\Schema::hasTable('crm_notifications')
                            && class_exists(\App\Models\CrmNotification::class);
                        $myNotifications = $hasNotifTable
                            ? \App\Models\CrmNotification::where('user_id', auth()->id())->latest()->take(10)->get()
                            : collect();
                        $unreadNotifCount = $hasNotifTable
                            ? \App\Models\CrmNotification::where('user_id', auth()->id())->where('is_read', false)->count()
                            : 0;
                    } catch (\Throwable $e) {
                        $myNotifications = collect();
                        $unreadNotifCount = 0;
                    }
                @endphp

                <div class="rk-notif-wrapper" id="rkNotifWrapper">
                    <button type="button" class="rk-notif-trigger" id="rkNotifTrigger" title="Notifications">
                        <i class="fa-regular fa-bell"></i>
                        @if($unreadNotifCount > 0)
                            <span class="rk-notif-badge">{{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}</span>
                        @endif
                    </button>

                    <div class="rk-notif-panel" id="rkNotifPanel">
                        <div class="rk-notif-header">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span class="rk-notif-title">Notifications</span>
                                @if($unreadNotifCount > 0)
                                    <span class="rk-notif-pill">{{ $unreadNotifCount }} New</span>
                                @endif
                            </div>
                            @if($unreadNotifCount > 0)
                                <form action="{{ route('notifications.markAllRead') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="rk-notif-mark-btn">Mark all read</button>
                                </form>
                            @endif
                        </div>

                        <div class="rk-notif-list">
                            @forelse($myNotifications as $notif)
                                <a href="{{ route('notifications.open', $notif->id) }}"
                                    class="rk-notif-item {{ !$notif->is_read ? 'unread' : '' }}">
                                    <div class="rk-notif-icon">
                                        <i class="fa-solid fa-bell"></i>
                                    </div>
                                    <div class="rk-notif-body">
                                        <div class="rk-notif-row-top">
                                            <span class="rk-notif-item-title">{{ $notif->title }}</span>
                                            @if(!$notif->is_read) <span class="rk-unread-dot"></span> @endif
                                        </div>
                                        <p class="rk-notif-msg">{{ $notif->message }}</p>
                                        <span class="rk-notif-time">{{ $notif->created_at->diffForHumans() }}</span>
                                    </div>
                                </a>
                            @empty
                                <div class="rk-notif-empty">
                                    <i class="fa-regular fa-bell-slash"
                                        style="font-size: 20px; display: block; margin-bottom: 6px; color: #94A3B8;"></i>
                                    No notifications yet.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Profile & Password Settings Link -->
                <a href="{{ route('profile.edit') }}" class="topbar-user-pill" title="Edit Profile, Email & Password">
                    <span class="topbar-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                    <div style="line-height: 1.15;">
                        <div style="font-size: 12px; font-weight: 700; color: #0F294A;">{{ auth()->user()->name }}</div>
                        <small style="font-size: 10px; color: #2563EB; text-transform: capitalize; font-weight: 600;">
                            {{ str_replace('_', ' ', auth()->user()->role) }}
                        </small>
                    </div>
                </a>

                <!-- Logout Confirmation Trigger -->
                <button type="button" class="rk-btn-danger" data-bs-toggle="modal" data-bs-target="#logoutConfirmModal"
                    title="Sign Out">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </div>
        </header>

        <main class="crm-content">
            @if(session('success'))
                <div class="rk-alert-success">
                    <i class="fa-solid fa-circle-check" style="color: #2563EB;"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="rk-alert-error">
                    <ul style="padding-left: 18px;">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Logout Confirmation Modal -->
    <div class="modal" id="logoutConfirmModal">
        <div class="modal-dialog" style="max-width: 390px;">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="modal-title">Sign Out</span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="text-align: center; padding: 26px 22px;">
                    <div
                        style="width: 50px; height: 50px; border-radius: 50%; background: #FEE2E2; color: #DC2626; display: inline-flex; align-items: center; justify-content: center; font-size: 19px; margin-bottom: 14px;">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </div>
                    <h4 style="font-size: 17px; font-weight: 800; color: #0F294A; margin-bottom: 6px;">
                        Ready to sign out?
                    </h4>
                    <p style="font-size: 13px; color: #64748B; line-height: 1.5;">
                        Your session will end. Sign back in anytime to continue.
                    </p>
                </div>
                <div class="modal-footer" style="justify-content: center;">
                    <button type="button" class="rk-btn-light" data-bs-dismiss="modal" style="padding: 9px 18px;">
                        Cancel
                    </button>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-navy"
                            style="background: #DC2626; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);">
                            <i class="fa-solid fa-right-from-bracket"></i> Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Core Interactive Script -->
    <script>
        (function () {
            function openModalEl(modalEl) {
                if (!modalEl) return;
                modalEl.classList.add('show');
                modalEl.style.display = 'flex';
            }

            function closeModalEl(modalEl) {
                if (!modalEl) return;
                modalEl.classList.remove('show');
                modalEl.style.display = 'none';
            }

            document.addEventListener('click', function (e) {
                const trigger = e.target.closest('[data-bs-toggle="modal"], [data-modal-target]');
                if (trigger) {
                    e.preventDefault();
                    const selector = trigger.getAttribute('data-bs-target') || trigger.getAttribute('data-modal-target');
                    let modalEl = selector ? document.querySelector(selector) : null;
                    if (!modalEl) modalEl = document.querySelector('.crm-content .modal');
                    if (modalEl) openModalEl(modalEl);
                    return;
                }

                const dismissBtn = e.target.closest('[data-bs-dismiss="modal"], .btn-close');
                if (dismissBtn) {
                    const modalEl = dismissBtn.closest('.modal');
                    if (modalEl) {
                        e.preventDefault();
                        closeModalEl(modalEl);
                    }
                    return;
                }

                if (e.target.classList && e.target.classList.contains('modal')) {
                    closeModalEl(e.target);
                    return;
                }

                const wsBtn = e.target.closest('#sbWsBtn');
                const wsMenu = document.getElementById('sbWsMenu');
                if (wsBtn && wsMenu) {
                    e.stopPropagation();
                    wsMenu.classList.toggle('open');
                    return;
                } else if (wsMenu) {
                    wsMenu.classList.remove('open');
                }

                const notifTrigger = e.target.closest('#rkNotifTrigger');
                const notifWrapper = document.getElementById('rkNotifWrapper');
                const notifPanel = document.getElementById('rkNotifPanel');
                if (notifTrigger && notifPanel) {
                    e.stopPropagation();
                    notifPanel.classList.toggle('is-open');
                    return;
                } else if (notifPanel && notifWrapper && !notifWrapper.contains(e.target)) {
                    notifPanel.classList.remove('is-open');
                }

                const sidebar = document.getElementById('crmSidebar');
                const backdrop = document.getElementById('sidebarBackdrop');
                if (e.target.closest('#mobileMenuBtn') && sidebar && backdrop) {
                    sidebar.classList.add('mobile-open');
                    backdrop.classList.add('active');
                } else if ((e.target.closest('#sbCloseMobile') || e.target.id === 'sidebarBackdrop') && sidebar && backdrop) {
                    sidebar.classList.remove('mobile-open');
                    backdrop.classList.remove('active');
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.modal.show').forEach(closeModalEl);
                }
            });

            document.addEventListener('DOMContentLoaded', function () {
                const searchInput = document.getElementById('globalSearchInput');
                const resultsBox = document.getElementById('globalSearchResults');
                let timer;

                if (searchInput && resultsBox) {
                    searchInput.addEventListener('input', function () {
                        clearTimeout(timer);
                        const q = this.value.trim();
                        if (!q) { resultsBox.style.display = 'none'; return; }
                        timer = setTimeout(() => {
                            fetch(`{{ route('global.search') }}?q=${encodeURIComponent(q)}`)
                                .then(r => r.json())
                                .then(data => {
                                    resultsBox.innerHTML = (!data.results || !data.results.length)
                                        ? '<div style="padding:14px;text-align:center;color:#64748B;font-size:13px;">No matching records found.</div>'
                                        : data.results.map(i => `
                                    <a href="${i.url}" style="display:flex;align-items:center;gap:10px;padding:10px 14px;border-bottom:1px solid #F1F5F9;">
                                        <span class="badge bg-soft-blue" style="padding:8px;"><i class="${i.icon}"></i></span>
                                        <div>
                                            <div style="font-weight:700;color:#0F294A;font-size:13px;">${i.title}</div>
                                            <small style="color:#64748B;font-size:11px;">${i.category} • ${i.subtitle}</small>
                                        </div>
                                    </a>`).join('');
                                    resultsBox.style.display = 'block';
                                })
                                .catch(() => { });
                        }, 250);
                    });
                }

                setInterval(function () {
                    fetch("{{ route('notifications.poll') }}")
                        .then(res => res.json())
                        .then(data => {
                            const trigger = document.getElementById('rkNotifTrigger');
                            const listBox = document.querySelector('#rkNotifPanel .rk-notif-list');
                            if (!trigger || !listBox) return;

                            let badge = trigger.querySelector('.rk-notif-badge');
                            if (data.unread_count > 0) {
                                if (!badge) {
                                    badge = document.createElement('span');
                                    badge.className = 'rk-notif-badge';
                                    trigger.appendChild(badge);
                                }
                                badge.textContent = data.unread_count > 9 ? '9+' : data.unread_count;
                            } else if (badge) {
                                badge.remove();
                            }

                            if (data.notifications && data.notifications.length > 0) {
                                listBox.innerHTML = data.notifications.map(n => `
                            <a href="${n.open_url}" class="rk-notif-item ${!n.is_read ? 'unread' : ''}">
                                <div class="rk-notif-icon"><i class="fa-solid fa-bell"></i></div>
                                <div class="rk-notif-body">
                                    <div class="rk-notif-row-top">
                                        <span class="rk-notif-item-title">${n.title}</span>
                                        ${!n.is_read ? '<span class="rk-unread-dot"></span>' : ''}
                                    </div>
                                    <p class="rk-notif-msg">${n.message}</p>
                                    <span class="rk-notif-time">${n.time_ago}</span>
                                </div>
                            </a>
                        `).join('');
                            }
                        })
                        .catch(() => { });
                }, 15000);
            });
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')
</body>

</html>