<nav class="top-navbar d-flex align-items-center justify-content-between px-4 bg-white border-bottom"
    style="height: 68px;">
    <div class="d-flex align-items-center gap-2 text-muted small">
        <i class="fa-solid fa-bars me-2"></i>
        <span>Workspace</span> / <span
            class="text-dark fw-semibold text-capitalize">{{ str_replace(['.index', '.'], ['', ' '], Route::currentRouteName()) }}</span>
    </div>

    <div class="d-flex align-items-center gap-3">
        <!-- Live Global Search Box -->
        <div class="position-relative" style="width: 300px;">
            <div class="input-group input-group-sm bg-light border rounded-3 px-2 py-1 align-items-center">
                <i class="fa-solid fa-magnifying-glass text-muted me-2"></i>
                <input type="text" id="globalSearchInput"
                    class="form-control form-control-sm border-0 bg-transparent p-0"
                    placeholder="Search project, task, client, employee..." autocomplete="off"
                    style="box-shadow: none; font-size: 13px;">
                <span class="badge bg-white text-muted border ms-1" style="font-size: 10px;">⌘ K</span>
            </div>

            <!-- Live Search Results Dropdown -->
            <div id="globalSearchDropdown"
                class="position-absolute start-0 end-0 mt-2 bg-white border rounded-3 shadow-lg d-none"
                style="z-index: 1055; max-height: 360px; overflow-y: auto; min-width: 340px;">
                <div id="globalSearchResults"></div>
            </div>
        </div>

        <!-- Notification Bell Dropdown -->
        @if(auth()->check())
            @php
                $unreadCount = auth()->user()->unreadNotifications->count();
            @endphp
            <div class="dropdown">
                <button class="btn btn-light border rounded-circle position-relative" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="fa-regular fa-bell"></i>
                    @if($unreadCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="font-size: 10px;">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end border-0 shadow mt-2 p-0" style="width: 320px;">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                        <span class="fw-bold small">Notifications</span>
                        <span class="badge bg-soft-blue text-primary">{{ $unreadCount }} New</span>
                    </div>
                    <div style="max-height: 280px; overflow-y: auto;">
                        @forelse(auth()->user()->notifications->take(6) as $notification)
                            <a href="{{ route('tasks.index') }}"
                                class="dropdown-item p-3 border-bottom text-wrap {{ is_null($notification->read_at) ? 'bg-light' : '' }}">
                                <div class="small fw-semibold text-dark">{{ $notification->data['title'] ?? 'Task Update' }}
                                </div>
                                <div class="text-muted" style="font-size: 11px;">{{ $notification->data['message'] ?? '' }}
                                </div>
                                <small class="text-primary"
                                    style="font-size: 10px;">{{ $notification->created_at->diffForHumans() }}</small>
                            </a>
                            @php $notification->markAsRead(); @endphp
                        @empty
                            <div class="p-3 text-center text-muted small">No notifications yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- User Profile Dropdown -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center gap-2 text-decoration-none dropdown-toggle text-dark"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center"
                        style="width:36px;height:36px;background:#162B4D;font-size:13px;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="d-none d-sm-block lh-1 text-start">
                        <div class="fw-semibold text-dark" style="font-size: 13px;">{{ auth()->user()->name }}</div>
                        <small class="text-muted text-capitalize"
                            style="font-size: 11px;">{{ auth()->user()->role }}</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2">
                    <li class="px-3 py-1">
                        <small class="text-muted d-block">Signed in as</small>
                        <strong class="small">{{ auth()->user()->email }}</strong>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger small fw-semibold">
                                <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @endif
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('globalSearchInput');
        const searchDropdown = document.getElementById('globalSearchDropdown');
        const searchResults = document.getElementById('globalSearchResults');
        let debounceTimer;

        if (!searchInput) return;

        // Ctrl + K or Cmd + K shortcut to focus search bar
        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
            if (e.key === 'Escape') {
                searchDropdown.classList.add('d-none');
            }
        });

        // Live Search on Typing
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            const query = this.value.trim();

            if (query.length === 0) {
                searchDropdown.classList.add('d-none');
                return;
            }

            debounceTimer = setTimeout(() => {
                fetch(`{{ route('global.search') }}?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (!data.results || data.results.length === 0) {
                            searchResults.innerHTML = `
                            <div class="p-3 text-center text-muted small">
                                No matching records found for "<strong>${query}</strong>"
                            </div>`;
                        } else {
                            searchResults.innerHTML = data.results.map(item => `
                            <a href="${item.url}" class="d-flex align-items-center justify-content-between p-2 px-3 border-bottom text-decoration-none text-dark" style="transition: background 0.15s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='#FFFFFF'">
                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                    <div class="rounded-2 d-flex align-items-center justify-content-center ${item.badge}" style="width: 30px; height: 30px; min-width: 30px;">
                                        <i class="${item.icon} small"></i>
                                    </div>
                                    <div class="text-truncate">
                                        <div class="fw-semibold small text-dark text-truncate">${item.title}</div>
                                        <div class="text-muted text-truncate" style="font-size: 11px;">${item.subtitle}</div>
                                    </div>
                                </div>
                                <span class="badge ${item.badge} ms-2" style="font-size: 10px;">${item.category}</span>
                            </a>
                        `).join('');
                        }
                        searchDropdown.classList.remove('d-none');
                    });
            }, 200);
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                searchDropdown.classList.add('d-none');
            }
        });
    });
</script>