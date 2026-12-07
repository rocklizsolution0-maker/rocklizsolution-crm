@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/details.css') }}">
@endpush

@php
    $isAdmin = auth()->user() && auth()->user()->role === 'admin';
    $liveSeconds = $employee->live_total_seconds;
    $hrs = floor($liveSeconds / 3600);
    $mins = floor(($liveSeconds % 3600) / 60);
    $secs = $liveSeconds % 60;
    $formattedLiveTime = sprintf('%02dh %02dm %02ds', $hrs, $mins, $secs);
@endphp

@section('content')
    <div class="rk-page-head">
        <div>
            <h2 class="rk-title">Team Member 360° Profile</h2>
            <p class="rk-subtitle">
                {{ $isAdmin ? 'Live login duration, logout logs, and assigned deliverables.' : 'Assigned projects and tasks overview.' }}
            </p>
        </div>
        <a href="{{ route('employees.index') }}" class="rk-btn-light">
            <i class="fa-solid fa-arrow-left"></i> Back to Team
        </a>
    </div>

    <!-- Top Blue Profile Banner -->
    <div class="det-hero-card">
        <div class="det-hero-left">
            <div class="det-avatar-xl">{{ strtoupper(substr($employee->name, 0, 2)) }}</div>
            <div>
                <div class="det-hero-title">{{ $employee->name }}</div>
                <div class="det-hero-sub">
                    <span><i class="fa-solid fa-user-tag"></i> {{ ucfirst(str_replace('_', ' ', $employee->role)) }}</span>
                    <span>•</span>
                    <span><i class="fa-regular fa-envelope"></i> {{ $employee->email }}</span>
                    @if($employee->phone)
                        <span>•</span>
                        <span><i class="fa-solid fa-phone"></i> {{ $employee->phone }}</span>
                    @endif
                </div>
            </div>
        </div>

        <div>
            @if($employee->is_online)
                <span
                    style="display: inline-flex; align-items: center; gap: 7px; background: #10B981; color: #FFFFFF; padding: 7px 14px; border-radius: 999px; font-size: 12px; font-weight: 800;">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #FFFFFF;"></span>
                    Currently Online
                </span>
            @else
                <span
                    style="display: inline-flex; align-items: center; gap: 7px; background: rgba(255,255,255,0.16); color: #FFFFFF; border: 1px solid rgba(255,255,255,0.3); padding: 7px 14px; border-radius: 999px; font-size: 12px; font-weight: 700;">
                    <i class="fa-regular fa-clock"></i>
                    {{ ($isAdmin && $employee->last_logout_at) ? 'Logged out ' . $employee->last_logout_at->diffForHumans() : 'Offline' }}
                </span>
            @endif
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="{{ $isAdmin ? 'rk-grid-4' : 'rk-grid-3' }}">
        @if($isAdmin)
            <!-- Live Login Duration Box (Sirf Admin Ko Dikhega) -->
            <div class="det-kpi-card">
                <span class="det-kpi-label">Total Logged Hours (Live)</span>
                <span class="det-kpi-val" id="empProfileLiveTimer" data-online="{{ $employee->is_online ? '1' : '0' }}"
                    data-seconds="{{ $liveSeconds }}">
                    {{ $formattedLiveTime }}
                </span>
                <span class="det-kpi-foot">
                    @if($employee->is_online)
                        <i class="fa-solid fa-circle" style="color: #10B981; font-size: 8px;"></i> Counting live session...
                    @elseif($employee->last_logout_at)
                        Logged out {{ $employee->last_logout_at->diffForHumans() }}
                    @else
                        No login activity recorded yet
                    @endif
                </span>
            </div>
        @endif

        <div class="det-kpi-card">
            <span class="det-kpi-label">Assigned Projects</span>
            <span class="det-kpi-val">{{ $projects->count() }}</span>
            <span
                class="det-kpi-foot">{{ $employee->workspace === 'digital_marketing' ? 'Marketing campaigns' : 'Web dev projects' }}</span>
        </div>

        <div class="det-kpi-card">
            <span class="det-kpi-label">Completed Tasks</span>
            <span class="det-kpi-val">{{ $completedTasksCount }} / {{ $tasks->count() }}</span>
            <span class="det-kpi-foot">{{ $activeTasksCount }} active tasks remaining</span>
        </div>

        <div class="det-kpi-card">
            <span class="det-kpi-label">Task Work Logged</span>
            <span class="det-kpi-val">{{ number_format($taskLoggedHours, 1) }} Hrs</span>
            <span class="det-kpi-foot">Submitted across {{ $tasks->count() }} tasks</span>
        </div>
    </div>

    @if($isAdmin)
        <!-- Exact Login / Logout Timestamp Strip (Sirf Admin Ko Dikhega) -->
        <div class="det-session-strip">
            <div class="det-session-item">
                <span class="det-session-lbl">Current Status</span>
                <span class="det-session-val" style="color: {{ $employee->is_online ? '#047857' : '#DC2626' }};">
                    {{ $employee->is_online ? 'Online & Active' : 'Offline (Signed Out)' }}
                </span>
            </div>

            <div class="det-session-item">
                <span class="det-session-lbl">Last Login Time (IST)</span>
                <span class="det-session-val">
                    {{ $employee->last_login_at ? $employee->last_login_at->timezone('Asia/Kolkata')->format('d M Y, h:i:s A') : 'Not logged in yet' }}
                </span>
            </div>

            <div class="det-session-item">
                <span class="det-session-lbl">Last Logout Time (IST)</span>
                <span class="det-session-val">
                    @if($employee->is_online)
                        <span style="color: #2563EB;">Active Session Running</span>
                    @elseif($employee->last_logout_at)
                        {{ $employee->last_logout_at->timezone('Asia/Kolkata')->format('d M Y, h:i:s A') }}
                    @else
                        N/A
                    @endif
                </span>
            </div>

            <div class="det-session-item">
                <span class="det-session-lbl">Time Since Login / Logout</span>
                <span class="det-session-val" style="color: #1D4ED8;">
                    @if($employee->is_online)
                        Logged in {{ $employee->last_login_at ? $employee->last_login_at->diffForHumans(null, true) : '0 mins' }}
                        ago
                    @elseif($employee->last_logout_at)
                        Logged out {{ $employee->last_logout_at->diffForHumans() }}
                    @else
                        —
                    @endif
                </span>
            </div>
        </div>
    @endif

    <!-- Assigned Projects & Tasks Tables -->
    <div class="rk-grid-5-7">
        <div class="crm-card">
            <h4 style="font-size: 16px; font-weight: 800; color: #0F294A; margin-bottom: 14px;">Assigned Projects</h4>
            @forelse($projects as $proj)
                <div
                    style="display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #F1F5F9;">
                    <div>
                        <a href="{{ route('projects.show', $proj->id) }}"
                            style="font-weight: 700; color: #0F294A; font-size: 13.5px;">
                            {{ $proj->title }}
                        </a>
                        <div style="font-size: 11.5px; color: #64748B;">Client: {{ $proj->client->name ?? 'N/A' }}</div>
                    </div>
                    <span class="badge bg-soft-blue">{{ $proj->stage }}</span>
                </div>
            @empty
                <p style="font-size: 13px; color: #64748B;">No projects assigned yet.</p>
            @endforelse
        </div>

        <div class="crm-card">
            <h4 style="font-size: 16px; font-weight: 800; color: #0F294A; margin-bottom: 14px;">Assigned Tasks</h4>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Logged / Est</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $task)
                            <tr>
                                <td>
                                    <a href="{{ route('tasks.show', $task->id) }}" style="font-weight: 700; color: #0F294A;">
                                        {{ $task->title }}
                                    </a>
                                    <div style="font-size: 11px; color: #64748B;">{{ $task->project->title ?? 'N/A' }}</div>
                                </td>
                                <td style="font-weight: 600; font-size: 12.5px;">
                                    {{ $task->logged_hours }} / {{ $task->estimated_hours }} Hrs
                                </td>
                                <td>
                                    <span class="badge {{ $task->status === 'Completed' ? 'bg-soft-green' : 'bg-soft-blue' }}">
                                        {{ $task->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; color: #64748B;">No tasks assigned yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@if($isAdmin)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const timerEl = document.getElementById('empProfileLiveTimer');
                if (!timerEl || timerEl.getAttribute('data-online') !== '1') return;

                function formatHMS(totalSec) {
                    const h = Math.floor(totalSec / 3600);
                    const m = Math.floor((totalSec % 3600) / 60);
                    const s = totalSec % 60;
                    return String(h).padStart(2, '0') + 'h ' +
                        String(m).padStart(2, '0') + 'm ' +
                        String(s).padStart(2, '0') + 's';
                }

                setInterval(function () {
                    let sec = parseInt(timerEl.getAttribute('data-seconds') || '0', 10) + 1;
                    timerEl.setAttribute('data-seconds', sec);
                    timerEl.textContent = formatHMS(sec);
                }, 1000);
            });
        </script>
    @endpush
@endif