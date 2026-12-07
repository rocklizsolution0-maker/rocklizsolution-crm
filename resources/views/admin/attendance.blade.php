@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/attendance.css') }}">
@endpush

@php
    $isMarketing = ($workspace ?? session('active_workspace', 'web_dev')) === 'digital_marketing';
    $badgeMap = [
        'Present'  => 'bg-soft-green',
        'Late'     => 'bg-soft-amber',
        'Half Day' => 'bg-soft-indigo',
        'Leave'    => 'bg-soft-blue',
        'Absent'   => 'bg-soft-red',
    ];
    $hasApprovedWfh = $todayWfh && $todayWfh->status === 'Approved';
    $canClockIn     = $isOfficeIp || $hasApprovedWfh;
@endphp

@section('content')
<div class="rk-page-head">
    <div>
        <h2 class="rk-title">Attendance & Remote Approvals</h2>
        <p class="rk-subtitle">
            {{ $isAdmin ? 'Showing attendance sheet for ' . \Carbon\Carbon::parse($selectedDate)->format('l, d M Y') : 'Direct check-in from office network, or request Admin approval for Work From Home.' }}
        </p>
    </div>

    @if($isAdmin)
    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 10px;">
        <button type="button" class="rk-btn-outline" data-bs-toggle="modal" data-bs-target="#officeIpModal">
            <i class="fa-solid fa-wifi"></i> Office Wi-Fi IP Settings ({{ $officeIps->count() }})
        </button>

        @if(!$isToday)
            <a href="{{ route('attendance.index') }}" class="rk-btn-light" title="Back to Today's Attendance">
                <i class="fa-solid fa-rotate-left"></i> Today
            </a>
        @endif

        <form action="{{ route('attendance.index') }}" method="GET" id="attendanceDateForm"
              style="display: flex; align-items: center; gap: 8px; background: #FFFFFF; border: 1px solid #2563EB; border-radius: 10px; padding: 6px 12px;">
            <i class="fa-regular fa-calendar" style="color: #2563EB;"></i>
            <input type="date" name="date" id="attendanceDatePicker" value="{{ $selectedDate }}"
                   style="border: none; font-size: 13px; font-weight: 700; color: #0F294A; outline: none; background: transparent; cursor: pointer;">
        </form>
    </div>
    @endif
</div>

@if(!$isAdmin)
<!-- =========================================================
     EMPLOYEE VIEW: Office Direct Present OR WFH Approval Gate
     ========================================================= -->
<div class="att-punch-banner">
    <div>
        <div class="att-punch-title">
            {{ \Carbon\Carbon::parse($todayIST)->format('l, d F Y') }}
        </div>
        <div class="att-punch-sub">
            @if($todayAttendance && $todayAttendance->clock_in)
                Clocked In at <strong>{{ $todayAttendance->clock_in->timezone('Asia/Kolkata')->format('h:i A') }}</strong>
                ({{ $todayAttendance->work_mode }})
                @if($todayAttendance->clock_out)
                    • Out at <strong>{{ $todayAttendance->clock_out->timezone('Asia/Kolkata')->format('h:i A') }}</strong>
                @endif
            @else
                On-time office cutoff: <strong>10:15 AM IST</strong>
            @endif
        </div>

        @if($isOfficeIp)
            <span class="att-network-pill att-net-ok">
                <i class="fa-solid fa-building-circle-check"></i> In Office Network ({{ $currentIp }}) • Direct Clock-In Enabled
            </span>
        @elseif($hasApprovedWfh)
            <span class="att-network-pill att-net-ok">
                <i class="fa-solid fa-house-laptop"></i> {{ $todayWfh->work_mode }} Approved • You Can Clock In Now
            </span>
        @elseif($todayWfh && $todayWfh->status === 'Pending')
            <span class="att-network-pill att-net-warn">
                <i class="fa-regular fa-clock"></i> Outside Office • WFH Request Pending Admin Approval
            </span>
        @else
            <span class="att-network-pill att-net-warn">
                <i class="fa-solid fa-house-lock"></i> Outside Office Network ({{ $currentIp }}) • WFH Approval Required
            </span>
        @endif
    </div>

    <div class="att-punch-actions">
        @if(!$todayAttendance || !$todayAttendance->clock_in)
            @if($canClockIn)
                <form action="{{ route('attendance.clockIn') }}" method="POST">
                    @csrf
                    <button type="submit" class="att-btn-in">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        {{ $isOfficeIp ? 'Clock In (Office Present)' : 'Clock In (Approved WFH)' }}
                    </button>
                </form>
            @else
                <button type="button" class="att-btn-wfh" data-bs-toggle="modal" data-bs-target="#wfhRequestModal">
                    <i class="fa-solid fa-paper-plane"></i> Request WFH / Remote Approval
                </button>
            @endif
        @elseif(!$todayAttendance->clock_out)
            <form action="{{ route('attendance.clockOut') }}" method="POST">
                @csrf
                <button type="submit" class="att-btn-out">
                    <i class="fa-solid fa-right-from-bracket"></i> Clock Out
                </button>
            </form>
        @else
            <span style="background: rgba(255,255,255,0.18); padding: 9px 16px; border-radius: 10px; font-size: 13px; font-weight: 700;">
                <i class="fa-solid fa-circle-check"></i> Shift Completed ({{ $todayAttendance->status }})
            </span>
        @endif
    </div>
</div>

<!-- Employee WFH Approval Requests History -->
<div class="crm-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
        <h4 style="font-size: 16px; font-weight: 800; color: #0F294A;">My WFH / Remote Approval Requests</h4>
        @if(!$isOfficeIp)
            <button type="button" class="rk-btn-outline" style="padding: 6px 12px; font-size: 12px;" data-bs-toggle="modal" data-bs-target="#wfhRequestModal">
                + Request WFH Approval
            </button>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>DATE</th>
                    <th>WORK MODE</th>
                    <th>REASON</th>
                    <th>APPROVAL STATUS</th>
                    <th>ADMIN REMARK</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myWfhRequests as $req)
                <tr>
                    <td style="font-weight: 700; color: #0F294A;">{{ $req->date->format('d M Y') }}</td>
                    <td><span class="badge bg-soft-blue">{{ $req->work_mode }}</span></td>
                    <td style="font-size: 12.5px;">{{ $req->reason }}</td>
                    <td>
                        <span class="badge {{ $req->status === 'Approved' ? 'bg-soft-green' : ($req->status === 'Rejected' ? 'bg-soft-red' : 'bg-soft-amber') }}">
                            {{ $req->status }}
                        </span>
                    </td>
                    <td style="font-size: 12px; color: #64748B;">{{ $req->admin_remark ?: '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 18px; color: #64748B;">No WFH requests submitted yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Employee Attendance Log -->
<div class="crm-card">
    <h4 style="font-size: 16px; font-weight: 800; color: #0F294A; margin-bottom: 14px;">My Attendance Log</h4>
    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>DATE</th>
                    <th>MODE</th>
                    <th>CLOCK IN</th>
                    <th>CLOCK OUT</th>
                    <th>STATUS</th>
                </tr>
            </thead>
            <tbody>
                @forelse($myHistory as $row)
                <tr>
                    <td style="font-weight: 700; color: #0F294A;">{{ $row->date->format('d M Y (D)') }}</td>
                    <td><span class="badge bg-soft-indigo">{{ $row->work_mode ?? 'Office' }}</span></td>
                    <td>{{ $row->clock_in ? $row->clock_in->timezone('Asia/Kolkata')->format('h:i A') : '—' }}</td>
                    <td>{{ $row->clock_out ? $row->clock_out->timezone('Asia/Kolkata')->format('h:i A') : ($row->clock_in ? 'Active' : '—') }}</td>
                    <td><span class="badge {{ $badgeMap[$row->status] ?? 'bg-soft-slate' }}">{{ $row->status }}</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px; color: #64748B;">No attendance records yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- WFH Request Modal -->
<div class="modal" id="wfhRequestModal">
    <div class="modal-dialog" style="max-width: 460px;">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title">Request WFH / Remote Work Approval</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('attendance.wfh.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="rk-grid-2" style="margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Date *</label>
                            <input type="date" name="date" value="{{ $todayIST }}" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Work Mode *</label>
                            <select name="work_mode" class="form-select" required>
                                <option value="Work From Home">Work From Home</option>
                                <option value="Client Site Visit">Client Site Visit</option>
                                <option value="Remote Work">Remote Work</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Reason for Not Coming to Office *</label>
                        <textarea name="reason" rows="3" class="form-control"
                                  placeholder="Explain why you are working remotely today..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-navy">
                        <i class="fa-solid fa-paper-plane"></i> Send to Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@else
<!-- =========================================================
     ADMIN VIEW: Pending WFH Approvals + Date-Filtered Register
     ========================================================= -->
@if($pendingRequests->isNotEmpty())
<div class="crm-card" style="border-color: #93C5FD; background: #EFF6FF;">
    <h4 style="font-size: 16px; font-weight: 800; color: #0F294A; margin-bottom: 12px;">
        <i class="fa-solid fa-bell" style="color: #2563EB;"></i> Pending WFH / Remote Approval Requests ({{ $pendingRequests->count() }})
    </h4>
    <div class="table-responsive" style="background: #FFFFFF; border-radius: 12px; border: 1px solid #DBEAFE;">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>DATE & MODE</th>
                    <th>REASON</th>
                    <th>APPROVE / REJECT</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingRequests as $req)
                <tr>
                    <td style="font-weight: 700; color: #0F294A;">{{ $req->user->name ?? 'Employee' }}</td>
                    <td>
                        <strong>{{ $req->date->format('d M Y') }}</strong>
                        <div><span class="badge bg-soft-blue">{{ $req->work_mode }}</span></div>
                    </td>
                    <td style="font-size: 12.5px; max-width: 260px;">{{ $req->reason }}</td>
                    <td>
                        <form action="{{ route('attendance.wfh.handle', $req->id) }}" method="POST" class="att-inline-form">
                            @csrf
                            <input type="text" name="admin_remark" class="form-control" placeholder="Optional remark"
                                   style="width: 145px; padding: 6px 9px; font-size: 12px;">
                            <button type="submit" name="action" value="Approved" class="btn-navy"
                                    style="background: #10B981; padding: 6px 12px; font-size: 12px;">
                                Approve
                            </button>
                            <button type="submit" name="action" value="Rejected" class="rk-btn-danger"
                                    style="padding: 6px 11px; font-size: 12px;">
                                Reject
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

<div class="att-kpi-grid">
    <div class="att-kpi-box"><span class="att-kpi-lbl">Present</span><span class="att-kpi-num" style="color: #047857;">{{ $summary['Present'] }}</span></div>
    <div class="att-kpi-box"><span class="att-kpi-lbl">Late</span><span class="att-kpi-num" style="color: #B45309;">{{ $summary['Late'] }}</span></div>
    <div class="att-kpi-box"><span class="att-kpi-lbl">Half Day</span><span class="att-kpi-num" style="color: #4338CA;">{{ $summary['Half Day'] }}</span></div>
    <div class="att-kpi-box"><span class="att-kpi-lbl">Leave</span><span class="att-kpi-num" style="color: #1D4ED8;">{{ $summary['Leave'] }}</span></div>
    <div class="att-kpi-box"><span class="att-kpi-lbl">Absent</span><span class="att-kpi-num" style="color: #DC2626;">{{ $summary['Absent'] }}</span></div>
</div>

<div class="crm-card">
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; margin-bottom: 14px;">
        <h4 style="font-size: 16px; font-weight: 800; color: #0F294A;">
            {{ $isMarketing ? 'Digital Marketing' : 'Web Development' }} Register — {{ \Carbon\Carbon::parse($selectedDate)->format('d M Y (l)') }}
        </h4>

        <span class="badge {{ $isToday ? 'bg-soft-green' : 'bg-soft-amber' }}">
            {{ $isToday ? 'Present Day (Live Sheet)' : 'Viewing Past / Selected Date' }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table-custom">
            <thead>
                <tr>
                    <th>EMPLOYEE</th>
                    <th>WORK MODE</th>
                    <th>IN / OUT (IST)</th>
                    <th>{{ $isToday ? 'SHIFT & LIVE LOGIN DURATION' : 'SHIFT DURATION' }}</th>
                    <th>STATUS</th>
                    <th>ADMIN OVERRIDE</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                    @php
                        $rec = $dailyRecords->get($emp->id);
                        $currentStatus = $rec ? $rec->status : 'Absent';
                    @endphp
                    <tr>
                        <td>
                            <a href="{{ route('employees.show', $emp->id) }}" style="font-weight: 700; color: #0F294A; display: block;">
                                {{ $emp->name }}
                            </a>
                            <small style="color: #64748B; text-transform: capitalize;">{{ str_replace('_', ' ', $emp->role) }}</small>
                        </td>

                        <td>
                            @if($rec)
                                <span class="badge {{ $rec->work_mode === 'Office' ? 'bg-soft-blue' : 'bg-soft-indigo' }}">
                                    {{ $rec->work_mode }}
                                </span>
                            @else
                                <span style="color: #94A3B8; font-size: 12px;">—</span>
                            @endif
                        </td>

                        <td style="font-size: 12px; font-weight: 600;">
                            @if($rec && $rec->clock_in)
                                In: {{ $rec->clock_in->timezone('Asia/Kolkata')->format('h:i A') }}
                                <br>
                                Out: {{ $rec->clock_out ? $rec->clock_out->timezone('Asia/Kolkata')->format('h:i A') : ($isToday ? 'Working' : 'Not clocked out') }}
                            @else
                                —
                            @endif
                        </td>

                        <td style="font-size: 12px;">
                            <strong style="color: #0F294A; display: block;">Shift: {{ $rec ? $rec->worked_duration : '—' }}</strong>
                            @if($isToday)
                                @if($emp->is_online)
                                    <span style="color: #047857; font-weight: 700;">
                                        ● Online ({{ $emp->last_login_at ? $emp->last_login_at->diffForHumans(null, true) : '0m' }})
                                    </span>
                                @elseif($emp->last_logout_at)
                                    <span style="color: #DC2626; font-weight: 600;">
                                        Out {{ $emp->last_logout_at->diffForHumans() }}
                                    </span>
                                @else
                                    <span style="color: #94A3B8;">Never logged in</span>
                                @endif
                            @endif
                        </td>

                        <td>
                            <span class="badge {{ $badgeMap[$currentStatus] ?? 'bg-soft-red' }}">
                                {{ $currentStatus }}
                            </span>
                        </td>

                        <td>
                            <form action="{{ route('attendance.mark') }}" method="POST" class="att-inline-form">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $emp->id }}">
                                <input type="hidden" name="date" value="{{ $selectedDate }}">

                                <select name="status" class="form-select" style="width: 112px; padding: 6px 8px; font-size: 12px; font-weight: 600;">
                                    @foreach(['Present', 'Late', 'Half Day', 'Leave', 'Absent'] as $st)
                                        <option value="{{ $st }}" {{ $currentStatus === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>

                                <input type="text" name="note" value="{{ $rec->note ?? '' }}" class="form-control"
                                       placeholder="Remark" style="width: 125px; padding: 6px 8px; font-size: 12px;">

                                <button type="submit" class="btn-navy" style="padding: 6px 11px; font-size: 12px;">
                                    Save
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 24px; color: #64748B;">No employees in this workspace.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Office Wi-Fi IP Settings Modal -->
<div class="modal" id="officeIpModal">
    <div class="modal-dialog" style="max-width: 500px;">
        <div class="modal-content">
            <div class="modal-header">
                <span class="modal-title">Allowed Office Wi-Fi IP Addresses</span>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="font-size: 12.5px; color: #64748B; margin-bottom: 14px;">
                    Employees on these Office IPs can mark <strong>Present directly without approval</strong>. Anyone outside must request WFH approval.
                </p>

                <form action="{{ route('attendance.ip.store') }}" method="POST" style="margin-bottom: 18px;">
                    @csrf
                    <div class="rk-grid-2" style="margin-bottom: 10px;">
                        <div>
                            <label class="form-label">Network Label *</label>
                            <input type="text" name="label" value="Main Office Wi-Fi" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Office IP Address *</label>
                            <input type="text" name="ip_address" value="{{ $currentIp }}" class="form-control" required>
                        </div>
                    </div>
                    <button type="submit" class="btn-navy" style="width: 100%;">
                        <i class="fa-solid fa-plus"></i> Save This IP ({{ $currentIp }}) as Office Wi-Fi
                    </button>
                </form>

                <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                    @forelse($officeIps as $ip)
                        <div class="att-ip-chip">
                            <span>{{ $ip->label }}: <strong>{{ $ip->ip_address }}</strong></span>
                            <form action="{{ route('attendance.ip.destroy', $ip->id) }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="border: none; background: transparent; color: #DC2626; cursor: pointer; font-weight: 800;">✕</button>
                            </form>
                        </div>
                    @empty
                        <small style="color: #DC2626;">No Office IP saved yet. Save your current IP above so office staff can clock in directly.</small>
                    @endforelse
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@if($isAdmin)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const datePicker = document.getElementById('attendanceDatePicker');
    const dateForm   = document.getElementById('attendanceDateForm');

    if (datePicker && dateForm) {
        datePicker.addEventListener('change', function () {
            if (this.value) {
                dateForm.submit();
            }
        });
    }
});
</script>
@endpush
@endif