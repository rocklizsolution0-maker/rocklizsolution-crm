@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/directory.css') }}">
@endpush

@php
    $isAdmin = auth()->user() && auth()->user()->role === 'admin';
    $isMarketing = ($workspace ?? session('active_workspace', 'web_dev')) === 'digital_marketing';
@endphp

@section('content')
    <div class="rk-page-head">
        <div>
            <h2 class="rk-title">{{ $isMarketing ? 'Digital Marketing Team' : 'Web Development Team' }}</h2>
            <p class="rk-subtitle">
                {{ $isAdmin ? 'Live online status, active logged-in duration, In-Office / WFH mode, and logout logs.' : 'Team directory and assigned workload overview.' }}
            </p>
        </div>

        @if($isAdmin)
            <button type="button" class="btn-navy" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                <i class="fa-solid fa-user-plus"></i> Add Team Member
            </button>
        @endif
    </div>

    <div class="dir-grid">
        @forelse($employees as $emp)
            @php
                $liveSeconds = $emp->live_total_seconds;
                $hrs = floor($liveSeconds / 3600);
                $mins = floor(($liveSeconds % 3600) / 60);
                $secs = $liveSeconds % 60;
                $formattedDuration = sprintf('\%02dh \%02dm \%02ds', $hrs, $mins, $secs);

                $att = $emp->todayAttendance;
                $wfh = $emp->todayWfhRequest;
            @endphp

            <div class="dir-card">
                <div>
                    <div class="dir-card-top">
                        <div class="dir-user-info">
                            <div class="dir-avatar">{{ strtoupper(substr($emp->name, 0, 2)) }}</div>
                            <div>
                                @if($isAdmin)
                                    <a href="{{ route('employees.show', $emp->id) }}" class="dir-name">{{ $emp->name }}</a>
                                @else
                                    <span class="dir-name">{{ $emp->name }}</span>
                                @endif
                                <span class="dir-role">{{ str_replace('_', ' ', $emp->role) }}</span>
                            </div>
                        </div>

                        @if($emp->is_online)
                            <span class="status-pill-online">
                                <span class="status-dot-live"></span> Online
                            </span>
                        @else
                            <span class="status-pill-offline">
                                <i class="fa-regular fa-clock"></i> Offline
                            </span>
                        @endif
                    </div>

                    <!-- Today's Work Location / Attendance Mode Pill -->
                    <div style="margin-bottom: 12px; display: flex; flex-wrap: wrap; gap: 6px;">
                        @if($att && $att->clock_in)
                            @if(($att->work_mode ?? 'Office') === 'Office')
                                <span class="badge bg-soft-blue">
                                    <i class="fa-solid fa-building-circle-check"></i> In Office ({{ $att->status }})
                                </span>
                            @else
                                <span class="badge bg-soft-indigo">
                                    <i class="fa-solid fa-house-laptop"></i> {{ $att->work_mode }} ({{$att->status }})
                                </span>
                            @endif
                        @elseif($att && in_array($att->status, ['Leave', 'Absent', 'Half Day']))
                            <span class="badge {{ $att->status === 'Leave' ? 'bg-soft-blue' : 'bg-soft-red' }}">
                                <i class="fa-solid fa-calendar-xmark"></i> {{ $att->status }} Today
                            </span>
                        @elseif($wfh && $wfh->status === 'Approved')
                            <span class="badge bg-soft-green">
                                <i class="fa-solid fa-circle-check"></i> {{ $wfh->work_mode }} Approved
                            </span>
                        @elseif($wfh && $wfh->status === 'Pending')
                            <span class="badge bg-soft-amber">
                                <i class="fa-regular fa-clock"></i> WFH Approval Pending
                            </span>
                        @else
                            <span class="badge bg-soft-slate">
                                <i class="fa-regular fa-circle-dot"></i> Not Clocked In Today
                            </span>
                        @endif
                    </div>

                    @if($isAdmin)
                        <!-- Live Session & Logout Duration Box (Sirf Admin Ko Dikhega) -->
                        <div class="dir-session-box">
                            <div>
                                <span class="dir-session-label">
                                    {{ $emp->is_online ? 'Active Login Duration (Live)' : 'Total Logged Hours' }}
                                </span>
                                <span class="dir-session-timer live-emp-timer" data-online="{{ $emp->is_online ? '1' : '0' }}"
                                    data-seconds="{{ $liveSeconds }}">
                                    {{ $formattedDuration }}
                                </span>
                            </div>

                            <div class="dir-logout-ago">
                                @if($emp->is_online)
                                    <span style="color: #047857; display: block;">
                                        Login:
                                        {{ $emp->last_login_at ? $emp->last_login_at->timezone('Asia/Kolkata')->format('h:i A') : 'Now' }}
                                    </span>
                                    <small style="color: #64748B; font-size: 10.5px;">
                                        Active {{ $emp->last_login_at ? $emp->last_login_at->diffForHumans(null, true) : '0m' }}
                                    </small>
                                @elseif($emp->last_logout_at)
                                    <span style="color: #DC2626; display: block;"
                                        title="{{ $emp->last_logout_at->timezone('Asia/Kolkata')->format('d M Y, h:i A') }}">
                                        Out {{ $emp->last_logout_at->diffForHumans() }}
                                    </span>
                                    <small style="color: #64748B; font-size: 10.5px;">
                                        At {{ $emp->last_logout_at->timezone('Asia/Kolkata')->format('h:i A') }}
                                    </small>
                                @else
                                    <span style="color: #94A3B8;">Never logged in</span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="dir-meta-list">
                        <div><i class="fa-regular fa-envelope"></i> {{ $emp->email }}</div>
                        <div><i class="fa-solid fa-phone"></i> {{ $emp->phone ?: 'Not provided' }}</div>
                        <div><i class="fa-solid fa-briefcase"></i>
                            {{ $emp->assigned_projects_count ?? $emp->assignedProjects()->count() }} Projects •
                            {{ $emp->tasks_count ?? $emp->tasks()->count() }} Tasks</div>
                    </div>
                </div>

                <div class="dir-card-foot">
                    <span class="badge bg-soft-blue">
                        {{ $emp->workspace === 'digital_marketing' ? 'Digital Marketing' : 'Web Development' }}
                    </span>

                    @if($isAdmin)
                        <a href="{{ route('employees.show', $emp->id) }}" class="rk-btn-outline"
                            style="padding: 6px 12px; font-size: 12px;">
                            View 360° Profile &rarr;
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="crm-card" style="grid-column: 1 / -1; text-align: center; padding: 34px; color: #64748B;">
                No team members in this department yet.
            </div>
        @endforelse
    </div>

    @if($isAdmin)
        <!-- Add Team Member Modal -->
        <div class="modal" id="addEmployeeModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <span class="modal-title">Add New Team Member</span>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('employees.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="rk-grid-2" style="margin-bottom: 14px;">
                                <div>
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control" placeholder="e.g. Rahul Verma" required>
                                </div>
                                <div>
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="email" class="form-control" placeholder="rahul@rockliz.com"
                                        required>
                                </div>
                            </div>

                            <div class="rk-grid-2" style="margin-bottom: 14px;">
                                <div>
                                    <label class="form-label">Phone Number</label>
                                    <input type="text" name="phone" class="form-control" placeholder="+91 9876543210">
                                </div>
                                <div>
                                    <label class="form-label">Role / Designation *</label>
                                    <select name="role" class="form-select" required>
                                        @if($isMarketing)
                                            <option value="seo_specialist">SEO Specialist</option>
                                            <option value="ads_manager">Performance Ads Manager</option>
                                            <option value="social_media_manager">Social Media Manager</option>
                                            <option value="content_creator">Content Creator</option>
                                        @else
                                            <option value="web_developer">Full-Stack Web Developer</option>
                                            <option value="frontend_developer">Frontend Developer</option>
                                            <option value="backend_developer">Backend Laravel Developer</option>
                                            <option value="ui_ux_designer">UI/UX Designer</option>
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="form-label">Login Password *</label>
                                <input type="text" name="password" class="form-control" value="Rockliz@123" required>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn-navy">
                                <i class="fa-solid fa-check"></i> Create Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@if($isAdmin)
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const timers = document.querySelectorAll('.live-emp-timer[data-online="1"]');
                if (!timers.length) return;

                function formatHMS(totalSec) {
                    const h = Math.floor(totalSec / 3600);
                    const m = Math.floor((totalSec % 3600) / 60);
                    const s = totalSec % 60;
                    return String(h).padStart(2, '0') + 'h ' +
                        String(m).padStart(2, '0') + 'm ' +
                        String(s).padStart(2, '0') + 's';
                }

                setInterval(function () {
                    timers.forEach(function (el) {
                        let sec = parseInt(el.getAttribute('data-seconds') || '0', 10) + 1;
                        el.setAttribute('data-seconds', sec);
                        el.textContent = formatHMS(sec);
                    });
                }, 1000);
            });
        </script>
    @endpush
@endif