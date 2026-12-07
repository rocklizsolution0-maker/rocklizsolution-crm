@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush

@php
    $isMarketing = ($workspace ?? session('active_workspace', 'web_dev')) === 'digital_marketing';
    $isCombined = ($revenueScope ?? 'workspace') === 'all';
@endphp

@section('content')
    <div class="rk-page-head">
        <div>
            <small id="liveDateTime"
                style="font-size: 11px; font-weight: 700; color: #2563EB; letter-spacing: 0.6px; display: block; margin-bottom: 4px;">
                {{ now()->timezone('Asia/Kolkata')->format('l, d F Y • h:i:s A') }}
            </small>
            <h2 class="rk-title"><span id="dynamicGreeting">Good afternoon</span>,
                {{ explode(' ', trim(auth()->user()->name))[0] }}.</h2>
            <p class="rk-subtitle">
                {{ $isMarketing ? "Digital Marketing CRM overview & campaign performance." : "Web Development agency overview & deliverables." }}
            </p>
        </div>

        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
            <form action="{{ route('dashboard') }}" method="GET"
                style="display: flex; align-items: center; gap: 8px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 10px; padding: 4px 10px;">
                <input type="hidden" name="rev_scope" value="{{ $revenueScope }}">
                <i class="fa-regular fa-calendar" style="color: #2563EB;"></i>
                <select name="month" onchange="this.form.submit()"
                    style="border: none; font-weight: 600; font-size: 13px; outline: none; background: transparent;">
                    <option value="all" {{ $selectedMonth === 'all' ? 'selected' : '' }}>All Months</option>
                    @foreach($monthLabels as $idx => $mLabel)
                        <option value="{{ $idx + 1 }}" {{ (string) $selectedMonth === (string) ($idx + 1) ? 'selected' : '' }}>
                            {{ $mLabel }}</option>
                    @endforeach
                </select>
                <select name="year" onchange="this.form.submit()"
                    style="border: none; font-weight: 600; font-size: 13px; outline: none; background: transparent;">
                    @foreach($availableYears as $yr)
                        <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                    @endforeach
                </select>
            </form>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('projects.index') }}" class="btn-navy"><i class="fa-solid fa-plus"></i> Create new</a>
            @endif
        </div>
    </div>

    <!-- 4 Top Stat Cards -->
    <div class="rk-grid-4">
        <div class="crm-card">
            <div class="stat-top"><span class="stat-label">{{ $isMarketing ? 'Marketing team' : 'Web dev team' }}</span>
                <div class="stat-icon-box"><i class="fa-solid fa-users"></i></div>
            </div>
            <div class="stat-num">{{ $totalEmployees }}</div>
            <div class="stat-trend">Active in department</div>
        </div>
        <div class="crm-card">
            <div class="stat-top"><span class="stat-label">Active clients</span>
                <div class="stat-icon-box"><i class="fa-regular fa-building"></i></div>
            </div>
            <div class="stat-num">{{ $activeClients }}</div>
            <div class="stat-trend">Verified accounts</div>
        </div>
        <div class="crm-card">
            <div class="stat-top"><span class="stat-label">New leads</span>
                <div class="stat-icon-box"><i class="fa-solid fa-bullseye"></i></div>
            </div>
            <div class="stat-num">{{ $newLeads }}</div>
            <div class="stat-trend">Pipeline inquiries</div>
        </div>
        <div class="crm-card">
            <div class="stat-top"><span
                    class="stat-label">{{ $isMarketing ? 'Active campaigns' : 'Active projects' }}</span>
                <div class="stat-icon-box"><i class="fa-solid fa-briefcase"></i></div>
            </div>
            <div class="stat-num">{{ $activeProjects }}</div>
            <div class="stat-trend">Ongoing deliverables</div>
        </div>
    </div>

    <!-- Revenue Graph & Task Overview -->
    <div class="{{ auth()->user()->role === 'admin' ? 'rk-grid-7-5' : '' }}">
        @if(auth()->user()->role === 'admin')
            <div class="rev-shell">
                <div>
                    <div class="rev-top-bar">
                        <div>
                            <span
                                class="rev-eyebrow">{{ $isCombined ? 'COMBINED AGENCY REVENUE' : ($isMarketing ? 'DIGITAL MARKETING REVENUE' : 'WEB DEVELOPMENT REVENUE') }}</span>
                            <h4 class="rev-heading">
                                {{ $isCombined ? 'Total Agency Received Revenue' : ($isMarketing ? 'Digital Marketing Revenue' : 'Web Development Revenue') }}
                            </h4>
                            <span
                                class="rev-subtext">{{ $selectedMonth === 'all' ? 'Jan - Dec ' . $selectedYear : $monthLabels[(int) $selectedMonth - 1] . ' ' . $selectedYear }}</span>
                        </div>
                        <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                            <div class="rev-toggle-group">
                                <a href="{{ route('dashboard', ['year' => $selectedYear, 'month' => $selectedMonth, 'rev_scope' => 'workspace']) }}"
                                    class="rev-pill {{ !$isCombined ? 'active-navy' : '' }}">
                                    {{ $isMarketing ? 'Marketing Only' : 'Web Dev Only' }}
                                </a>
                                <a href="{{ route('dashboard', ['year' => $selectedYear, 'month' => $selectedMonth, 'rev_scope' => 'all']) }}"
                                    class="rev-pill {{ $isCombined ? 'active-navy' : '' }}">
                                    Combined (Both)
                                </a>
                            </div>
                            <a href="{{ route('payments.index') }}" class="rk-btn-outline">+ Payment</a>
                        </div>
                    </div>

                    <div class="rev-figure-row">
                        <span class="rev-big-amount">₹{{ number_format($totalRevenue) }}</span>
                        <span class="rev-chip rev-chip-collected">Collected</span>
                        <span class="rev-chip rev-chip-pending">Pending: ₹{{ number_format($pendingRevenue) }}</span>
                    </div>

                    @if($isCombined)
                        <div class="rev-split-strip">
                            <div class="rev-split-box"><span style="font-size:12px;color:#64748B;">Web Development</span><strong
                                    style="color:#0F294A;">₹{{ number_format($webDevRevenue) }}</strong></div>
                            <div class="rev-split-box"><span style="font-size:12px;color:#64748B;">Digital Marketing</span><strong
                                    style="color:#1D4ED8;">₹{{ number_format($dmRevenue) }}</strong></div>
                        </div>
                    @endif
                </div>
                <div class="rev-canvas-wrap"><canvas id="revenueChart" height="{{ $isCombined ? '102' : '118' }}"></canvas>
                </div>
            </div>
        @endif

        <div class="crm-card">
            <h4 style="font-size: 17px; font-weight: 800; color: #0F294A; margin-bottom: 4px;">Task overview</h4>
            <p style="font-size: 12px; color: #64748B; margin-bottom: 16px;">Workload progress at a glance</p>
            <div style="display: flex; justify-content: space-between; align-items: baseline;">
                <div><strong style="font-size: 26px; color: #0F294A;">{{ $tasksTotal }}</strong> <span
                        style="font-size: 12px; color: #64748B;">Total tasks</span></div>
                <span style="font-size: 12.5px; font-weight: 700; color: #1D4ED8;">{{ $completionRate }}% completed</span>
            </div>
            <div class="progress">
                <div class="progress-bar" style="width: {{ $completionRate }}%"></div>
            </div>
            <div class="task-stat-row"><span>Completed</span><strong>{{ $tasksCompleted }}</strong></div>
            <div class="task-stat-row"><span>In progress</span><strong>{{ $tasksProgress }}</strong></div>
            <div class="task-stat-row" style="border: none;"><span>Pending</span><strong>{{ $tasksPending }}</strong></div>
        </div>
    </div>

    <!-- Recent Projects & Recent Tasks -->
    <div class="rk-grid-5-7">
        <div class="crm-card">
            <div style="display: flex; justify-content: space-between; margin-bottom: 14px;">
                <h5 style="font-weight: 800; color: #0F294A;">{{ $isMarketing ? 'Recent Campaigns' : 'Recent Projects' }}
                </h5>
                <a href="{{ route('projects.index') }}" style="font-size: 12px; color: #2563EB; font-weight: 600;">View
                    all</a>
            </div>
            @forelse($myProjects as $proj)
                <div
                    style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #F1F5F9;">
                    <div>
                        <a href="{{ route('projects.show', $proj->id) }}"
                            style="font-weight: 700; font-size: 13px; color: #0F294A;">{{ $proj->title }}</a>
                        <div style="font-size: 11px; color: #64748B;">Client: {{ $proj->client->name ?? 'N/A' }}</div>
                    </div>
                    <span class="badge bg-soft-blue">{{ $proj->stage }}</span>
                </div>
            @empty
                <p style="font-size: 13px; color: #64748B;">No records yet.</p>
            @endforelse
        </div>

        <div class="crm-card">
            <div style="display: flex; justify-content: space-between; margin-bottom: 14px;">
                <h5 style="font-weight: 800; color: #0F294A;">Recent Tasks</h5>
                <a href="{{ route('tasks.index') }}" style="font-size: 12px; color: #2563EB; font-weight: 600;">Open
                    tasks</a>
            </div>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Target</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myTasks as $t)
                            <tr>
                                <td>
                                    <a href="{{ route('tasks.show', $t->id) }}"
                                        style="font-weight: 700; color: #0F294A;">{{ $t->title }}</a>
                                    <div style="font-size: 11px; color: #64748B;">{{ $t->project->title }}</div>
                                </td>
                                <td style="font-weight: 600;">{{ $t->estimated_hours }} Hrs</td>
                                <td><span class="badge bg-soft-blue">{{ $t->status }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; color: #64748B;">No tasks found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. Live IST Clock & Dynamic Greeting (Updates Every Second)
            const liveDateTimeEl = document.getElementById('liveDateTime');
            const greetingEl = document.getElementById('dynamicGreeting');

            function updateLiveClockAndGreeting() {
                const now = new Date();

                const weekday = now.toLocaleDateString('en-US', { timeZone: 'Asia/Kolkata', weekday: 'long' });
                const day = now.toLocaleDateString('en-US', { timeZone: 'Asia/Kolkata', day: '2-digit' });
                const month = now.toLocaleDateString('en-US', { timeZone: 'Asia/Kolkata', month: 'long' });
                const year = now.toLocaleDateString('en-US', { timeZone: 'Asia/Kolkata', year: 'numeric' });
                const timeStr = now.toLocaleTimeString('en-US', {
                    timeZone: 'Asia/Kolkata',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: true
                });

                if (liveDateTimeEl) {
                    liveDateTimeEl.textContent = `${weekday}, ${day} ${month} ${year} • ${timeStr}`;
                }

                if (greetingEl) {
                    const istHour = parseInt(now.toLocaleTimeString('en-US', {
                        timeZone: 'Asia/Kolkata',
                        hour: '2-digit',
                        hour12: false
                    }), 10);

                    if (istHour >= 5 && istHour < 12) {
                        greetingEl.textContent = 'Good morning';
                    } else if (istHour >= 12 && istHour < 17) {
                        greetingEl.textContent = 'Good afternoon';
                    } else {
                        greetingEl.textContent = 'Good evening';
                    }
                }
            }

            updateLiveClockAndGreeting();
            setInterval(updateLiveClockAndGreeting, 1000);

            // 2. Revenue Chart
            const chartCanvas = document.getElementById('revenueChart');
            if (chartCanvas) {
                const ctx = chartCanvas.getContext('2d');
                const isCombined = @json($isCombined);

                const blueGrad = ctx.createLinearGradient(0, 0, 0, 220);
                blueGrad.addColorStop(0, 'rgba(37, 99, 235, 0.28)');
                blueGrad.addColorStop(1, 'rgba(37, 99, 235, 0.01)');

                const navyGrad = ctx.createLinearGradient(0, 0, 0, 220);
                navyGrad.addColorStop(0, 'rgba(15, 41, 74, 0.25)');
                navyGrad.addColorStop(1, 'rgba(15, 41, 74, 0.01)');

                const datasets = isCombined ? [
                    {
                        label: 'Web Dev (₹)',
                        data: @json($webDevMonthlyRevenue),
                        borderColor: '#0F294A',
                        backgroundColor: navyGrad,
                        borderWidth: 2.5,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Digital Marketing (₹)',
                        data: @json($dmMonthlyRevenue),
                        borderColor: '#2563EB',
                        backgroundColor: blueGrad,
                        borderWidth: 2.5,
                        tension: 0.4,
                        fill: true
                    }
                ] : [
                    {
                        label: 'Received Revenue (₹)',
                        data: @json($monthlyRevenue),
                        borderColor: '#1D4ED8',
                        backgroundColor: blueGrad,
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true
                    }
                ];

                new Chart(ctx, {
                    type: 'line',
                    data: { labels: @json($monthLabels), datasets },
                    options: {
                        plugins: { legend: { display: isCombined } },
                        scales: {
                            x: { grid: { display: false } },
                            y: { beginAtZero: true, ticks: { callback: v => '₹' + (v / 1000) + 'k' } }
                        }
                    }
                });
            }
        });
    </script>
@endpush