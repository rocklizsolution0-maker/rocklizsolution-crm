<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use App\Models\CrmNotification;
use App\Mail\WorkAssignedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user && $user->role === 'admin';
        $workspace = !$isAdmin
            ? ($user->workspace ?? 'web_dev')
            : session('active_workspace', 'web_dev');

        $tasksQuery = Task::with(['project', 'employee'])
            ->whereHas('project', function ($q) use ($workspace) {
                $q->where('workspace', $workspace);
            })
            ->latest();

        if (!$isAdmin) {
            $tasksQuery->where('assigned_to', $user->id);
        }

        $tasks = $tasksQuery->get();
        $pendingCount = $tasks->where('status', 'Pending')->count();
        $progressCount = $tasks->where('status', 'In Progress')->count();
        $reviewCount = $tasks->where('status', 'In Review')->count();
        $completedCount = $tasks->where('status', 'Completed')->count();

        $projects = Project::where('workspace', $workspace)
            ->where('status', '!=', 'Completed')
            ->orderBy('title')
            ->get();

        $employees = User::where('role', '!=', 'admin')
            ->where('workspace', $workspace)
            ->orderBy('name')
            ->get();

        return view('admin.tasks', compact(
            'tasks',
            'pendingCount',
            'progressCount',
            'reviewCount',
            'completedCount',
            'projects',
            'employees',
            'workspace'
        ));
    }

    public function show(Task $task)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && (int) $task->assigned_to !== (int) $user->id) {
            abort(403, 'You are not assigned to this task.');
        }

        $task->load(['project', 'employee']);

        return view('admin.task_show', compact('task'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'required|exists:users,id',
            'work_type' => 'required|string|max:100',
            'priority' => 'required|in:Low,Medium,High',
            'estimated_hours' => 'required|numeric|min:0.5',
            'due_at' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $task = Task::create([
            'title' => $request->title,
            'project_id' => $request->project_id,
            'assigned_to' => $request->assigned_to,
            'work_type' => $request->work_type,
            'priority' => $request->priority,
            'estimated_hours' => $request->estimated_hours,
            'logged_hours' => 0,
            'due_at' => $request->due_at,
            'description' => $request->description,
            'status' => 'Pending',
        ]);

        $task->load(['project', 'employee']);

        // 1. In-App Bell Notification + 2. Email Notification to Employee
        if ($task->employee) {
            $detailUrl = route('tasks.show', $task->id);
            $dueFormatted = \Carbon\Carbon::parse($task->due_at)->format('d M Y, h:i A');

            CrmNotification::create([
                'user_id' => $task->employee->id,
                'title' => 'New Task Assigned',
                'message' => "Task '{$task->title}' assigned under {$task->project->title} (Due: {$dueFormatted}). Click to view details.",
                'url' => $detailUrl,
                'is_read' => false,
            ]);

            if (!empty($task->employee->email)) {
                try {
                    Mail::to($task->employee->email)->send(new WorkAssignedMail(
                        recipientName: $task->employee->name,
                        heading: 'New Task Assigned to You',
                        badgeText: "{$task->work_type} • {$task->priority} Priority",
                        itemTitle: $task->title,
                        details: [
                            'Project / Campaign' => $task->project->title ?? 'N/A',
                            'Estimated Hours' => "{$task->estimated_hours} Hrs",
                            'Deadline' => $dueFormatted,
                            'Instructions' => $task->description ?: 'Check task details in CRM',
                        ],
                        actionUrl: $detailUrl,
                        actionLabel: 'Open Task Details & Submit Work'
                    ));
                } catch (\Throwable $e) {
                    // Email server issue hone par bhi task save rahega
                }
            }
        }

        return redirect()->route('tasks.index')->with('success', 'Task assigned & notification + email sent to employee!');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:Pending,In Progress,In Review,Completed',
        ]);

        $task->update(['status' => $request->status]);

        return back()->with('success', "Task status updated to {$request->status}!");
    }

    public function submitWork(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:In Progress,In Review,Completed',
            'logged_hours' => 'required|numeric|min:0',
            'submission_link' => 'nullable|url|max:255',
            'submission_note' => 'required|string',
        ]);

        $task->update([
            'status' => $request->status,
            'logged_hours' => $request->logged_hours,
            'submission_link' => $request->submission_link,
            'submission_note' => $request->submission_note,
        ]);

        $task->load('project');
        $detailUrl = route('tasks.show', $task->id);
        $submitter = Auth::user()->name;

        // Notify All Admins (Bell Icon + Email)
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            CrmNotification::create([
                'user_id' => $admin->id,
                'title' => 'Task Work Submitted',
                'message' => "{$submitter} submitted work on '{$task->title}' ({$task->status} • {$task->logged_hours} Hrs). Click to review.",
                'url' => $detailUrl,
                'is_read' => false,
            ]);

            if (!empty($admin->email)) {
                try {
                    Mail::to($admin->email)->send(new WorkAssignedMail(
                        recipientName: $admin->name,
                        heading: 'Employee Submitted Task Work',
                        badgeText: "Status: {$task->status}",
                        itemTitle: $task->title,
                        details: [
                            'Submitted By' => $submitter,
                            'Project' => $task->project->title ?? 'N/A',
                            'Logged Hours' => "{$task->logged_hours} / {$task->estimated_hours} Hrs",
                            'Work Notes' => $task->submission_note,
                        ],
                        actionUrl: $detailUrl,
                        actionLabel: 'Review Submitted Work'
                    ));
                } catch (\Throwable $e) {
                }
            }
        }

        return back()->with('success', 'Work submitted & Admin notified!');
    }
}