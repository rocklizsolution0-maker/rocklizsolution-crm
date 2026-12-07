<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\OfficeIp;
use App\Models\WfhRequest;
use App\Models\User;
use App\Models\CrmNotification;
use App\Mail\WorkAssignedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user->role === 'admin';
        $todayIST = now()->timezone('Asia/Kolkata')->toDateString();

        // Default me present day (aaj ki IST date) rahegi; sirf date change karne par selected date load hogi
        $selectedDate = $request->filled('date')
            ? \Carbon\Carbon::parse($request->input('date'))->toDateString()
            : $todayIST;

        $isToday = ($selectedDate === $todayIST);
        $workspace = session('active_workspace', 'web_dev');
        $currentIp = $request->ip();

        $officeIps = OfficeIp::orderBy('id')->get();
        $isOfficeIp = $officeIps->contains('ip_address', $currentIp);

        // Employee Data
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->where('date', $todayIST)
            ->first();

        $todayWfh = WfhRequest::where('user_id', $user->id)
            ->where('date', $todayIST)
            ->first();

        $myWfhRequests = WfhRequest::where('user_id', $user->id)
            ->orderByDesc('date')
            ->take(10)
            ->get();

        $myHistory = Attendance::where('user_id', $user->id)
            ->orderByDesc('date')
            ->take(30)
            ->get();

        // Admin Data (Exact selectedDate ke hisab se filter hoga)
        $employees = collect();
        $dailyRecords = collect();
        $pendingRequests = collect();
        $summary = ['Present' => 0, 'Late' => 0, 'Half Day' => 0, 'Leave' => 0, 'Absent' => 0];

        if ($isAdmin) {
            $employees = User::where('role', '!=', 'admin')
                ->where('workspace', $workspace)
                ->orderBy('name')
                ->get();

            $dailyRecords = Attendance::where('date', $selectedDate)
                ->whereIn('user_id', $employees->pluck('id'))
                ->get()
                ->keyBy('user_id');

            foreach ($employees as $emp) {
                $rec = $dailyRecords->get($emp->id);
                if ($rec && isset($summary[$rec->status])) {
                    $summary[$rec->status]++;
                } else {
                    $summary['Absent']++;
                }
            }

            $pendingRequests = WfhRequest::with('user')
                ->where('status', 'Pending')
                ->orderBy('date')
                ->get();
        }

        return view('admin.attendance', compact(
            'isAdmin',
            'todayIST',
            'selectedDate',
            'isToday',
            'workspace',
            'currentIp',
            'officeIps',
            'isOfficeIp',
            'todayAttendance',
            'todayWfh',
            'myWfhRequests',
            'myHistory',
            'employees',
            'dailyRecords',
            'pendingRequests',
            'summary'
        ));
    }

    /**
     * Employee Clock-In: Sirf Office IP ya Approved WFH par hi allowed hoga
     */
    public function clockIn(Request $request)
    {
        $user = Auth::user();
        $nowIST = now()->timezone('Asia/Kolkata');
        $todayIST = $nowIST->toDateString();
        $currentIp = $request->ip();

        $existing = Attendance::where('user_id', $user->id)
            ->where('date', $todayIST)
            ->first();

        if ($existing && $existing->clock_in) {
            return back()->with('success', 'You have already clocked in today!');
        }

        $isOfficeIp = OfficeIp::where('ip_address', $currentIp)->exists();
        $approvedWfh = WfhRequest::where('user_id', $user->id)
            ->where('date', $todayIST)
            ->where('status', 'Approved')
            ->first();

        if (!$isOfficeIp && !$approvedWfh) {
            return back()->withErrors([
                'clock' => "Clock-In Blocked! Your IP ({$currentIp}) is outside the Office Network. Please submit a WFH / Remote Approval request first."
            ]);
        }

        $workMode = $isOfficeIp ? 'Office' : ($approvedWfh->work_mode ?? 'Work From Home');
        $lateCutoff = $nowIST->copy()->setTime(10, 15, 0);
        $status = $nowIST->gt($lateCutoff) ? 'Late' : 'Present';

        Attendance::updateOrCreate(
            ['user_id' => $user->id, 'date' => $todayIST],
            [
                'clock_in' => now(),
                'status' => $status,
                'work_mode' => $workMode,
                'clock_in_ip' => $currentIp,
                'marked_by' => $user->id,
            ]
        );

        return back()->with('success', "Clocked in at {$nowIST->format('h:i A')} ({$status} • {$workMode})!");
    }

    /**
     * Employee Clock-Out
     */
    public function clockOut()
    {
        $user = Auth::user();
        $nowIST = now()->timezone('Asia/Kolkata');
        $todayIST = $nowIST->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $todayIST)
            ->first();

        if (!$attendance || !$attendance->clock_in) {
            return back()->withErrors(['clock' => 'Please clock in first before clocking out.']);
        }

        if ($attendance->clock_out) {
            return back()->with('success', 'You have already clocked out for today.');
        }

        $attendance->update(['clock_out' => now()]);

        return back()->with('success', "Clocked out at {$nowIST->format('h:i A')}. Great work today!");
    }

    /**
     * Employee submits WFH / Remote Work Approval Request
     */
    public function submitWfhRequest(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'work_mode' => 'required|in:Work From Home,Client Site Visit,Remote Work',
            'reason' => 'required|string|max:500',
        ]);

        $user = Auth::user();
        $reqDate = \Carbon\Carbon::parse($request->date)->toDateString();

        WfhRequest::updateOrCreate(
            ['user_id' => $user->id, 'date' => $reqDate],
            [
                'work_mode' => $request->work_mode,
                'reason' => $request->reason,
                'status' => 'Pending',
                'approved_by' => null,
                'admin_remark' => null,
            ]
        );

        $admins = User::where('role', 'admin')->get();
        $dateLabel = \Carbon\Carbon::parse($reqDate)->format('d M Y');

        foreach ($admins as $admin) {
            CrmNotification::create([
                'user_id' => $admin->id,
                'title' => 'WFH / Remote Approval Request',
                'message' => "{$user->name} requested {$request->work_mode} for {$dateLabel}. Click to review.",
                'url' => route('attendance.index'),
                'is_read' => false,
            ]);

            if (!empty($admin->email)) {
                try {
                    Mail::to($admin->email)->send(new WorkAssignedMail(
                        recipientName: $admin->name,
                        heading: 'New WFH / Remote Work Request',
                        badgeText: $request->work_mode,
                        itemTitle: "{$user->name} — {$dateLabel}",
                        details: [
                            'Employee' => $user->name,
                            'Date' => $dateLabel,
                            'Work Mode' => $request->work_mode,
                            'Reason' => $request->reason,
                        ],
                        actionUrl: route('attendance.index'),
                        actionLabel: 'Approve or Reject Request'
                    ));
                } catch (\Throwable $e) {
                }
            }
        }

        return back()->with('success', 'WFH / Remote request sent to Admin for approval!');
    }

    /**
     * Admin Approves or Rejects WFH Request
     */
    public function handleWfhRequest(Request $request, WfhRequest $wfhRequest)
    {
        $request->validate([
            'action' => 'required|in:Approved,Rejected',
            'admin_remark' => 'nullable|string|max:255',
        ]);

        $wfhRequest->update([
            'status' => $request->action,
            'approved_by' => Auth::id(),
            'admin_remark' => $request->admin_remark,
        ]);

        $dateLabel = $wfhRequest->date->format('d M Y');

        CrmNotification::create([
            'user_id' => $wfhRequest->user_id,
            'title' => "WFH Request {$request->action}",
            'message' => "Admin {$request->action} your {$wfhRequest->work_mode} request for {$dateLabel}.",
            'url' => route('attendance.index'),
            'is_read' => false,
        ]);

        if ($wfhRequest->user && !empty($wfhRequest->user->email)) {
            try {
                Mail::to($wfhRequest->user->email)->send(new WorkAssignedMail(
                    recipientName: $wfhRequest->user->name,
                    heading: "Your WFH Request was {$request->action}",
                    badgeText: $request->action,
                    itemTitle: "{$wfhRequest->work_mode} — {$dateLabel}",
                    details: [
                        'Status' => $request->action,
                        'Date' => $dateLabel,
                        'Admin Remark' => $request->admin_remark ?: 'No remarks',
                    ],
                    actionUrl: route('attendance.index'),
                    actionLabel: 'Open Attendance & Clock In'
                ));
            } catch (\Throwable $e) {
            }
        }

        return back()->with('success', "Request marked as {$request->action}!");
    }

    /**
     * Admin Adds Allowed Office IP Address
     */
    public function storeOfficeIp(Request $request)
    {
        $request->validate([
            'label' => 'required|string|max:100',
            'ip_address' => 'required|ip|unique:office_ips,ip_address',
        ]);

        OfficeIp::create([
            'label' => $request->label,
            'ip_address' => $request->ip_address,
        ]);

        return back()->with('success', 'Office Wi-Fi IP added! Employees on this network can now clock in directly.');
    }

    /**
     * Admin Deletes Office IP
     */
    public function destroyOfficeIp(OfficeIp $officeIp)
    {
        $officeIp->delete();
        return back()->with('success', 'Office IP removed.');
    }

    /**
     * Admin Manual Attendance Override (Usi selected date par save karega)
     */
    public function markByAdmin(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'status' => 'required|in:Present,Late,Half Day,Leave,Absent',
            'work_mode' => 'nullable|string|max:60',
            'note' => 'nullable|string|max:255',
        ]);

        $targetDate = \Carbon\Carbon::parse($request->date)->toDateString();

        $record = Attendance::firstOrNew([
            'user_id' => $request->user_id,
            'date' => $targetDate,
        ]);

        if (in_array($request->status, ['Present', 'Late', 'Half Day']) && !$record->clock_in) {
            $record->clock_in = \Carbon\Carbon::parse($targetDate . ' 10:00:00', 'Asia/Kolkata')->utc();
        }

        if (in_array($request->status, ['Absent', 'Leave'])) {
            $record->clock_in = null;
            $record->clock_out = null;
        }

        $record->status = $request->status;
        $record->work_mode = $request->work_mode ?? ($record->work_mode ?: 'Office');
        $record->note = $request->note;
        $record->marked_by = Auth::id();
        $record->save();

        return redirect()->route('attendance.index', ['date' => $targetDate])
            ->with('success', "Attendance updated to {$request->status} for " . \Carbon\Carbon::parse($targetDate)->format('d M Y') . "!");
    }
}