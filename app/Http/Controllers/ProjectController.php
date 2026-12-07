<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Client;
use App\Models\User;
use App\Models\CrmNotification;
use App\Mail\WorkAssignedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user && $user->role === 'admin';
        $workspace = !$isAdmin
            ? ($user->workspace ?? 'web_dev')
            : session('active_workspace', 'web_dev');

        $query = Project::with(['client', 'assignee'])
            ->where('workspace', $workspace)
            ->where('status', '!=', 'Completed')
            ->latest();

        if (!$isAdmin) {
            $query->where('assigned_to', $user->id);
        }

        $projects = $query->get();
        $clients = Client::orderBy('name')->get();
        $employees = User::where('role', '!=', 'admin')
            ->where('workspace', $workspace)
            ->orderBy('name')
            ->get();

        return view('admin.projects', compact('projects', 'clients', 'employees', 'workspace'));
    }

    public function completed()
    {
        $user = Auth::user();
        $isAdmin = $user && $user->role === 'admin';
        $workspace = !$isAdmin
            ? ($user->workspace ?? 'web_dev')
            : session('active_workspace', 'web_dev');

        $completedQuery = Project::with(['client', 'assignee'])
            ->where('workspace', $workspace)
            ->where('status', 'Completed')
            ->latest();

        $activeQuery = Project::where('workspace', $workspace)
            ->where('status', '!=', 'Completed')
            ->latest();

        if (!$isAdmin) {
            $completedQuery->where('assigned_to', $user->id);
            $activeQuery->where('assigned_to', $user->id);
        }

        $completedProjects = $completedQuery->get();
        $activeProjects = $activeQuery->get();

        return view('admin.completed_projects', compact('completedProjects', 'activeProjects', 'workspace'));
    }

    public function show(Project $project)
    {
        $user = Auth::user();
        if ($user->role !== 'admin' && (int) $project->assigned_to !== (int) $user->id) {
            abort(403, 'You are not assigned to this project.');
        }

        $project->load(['client', 'assignee', 'tasks.employee', 'payments']);

        return view('admin.project_show', compact('project'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'client_id' => 'required|exists:clients,id',
            'assigned_to' => 'required|exists:users,id',
            'stage' => 'required|string|max:120',
            'budget' => 'required|numeric|min:0',
            'deadline' => 'nullable|date',
            'credentials' => 'nullable|string',
        ]);

        $workspace = session('active_workspace', 'web_dev');

        $project = Project::create([
            'title' => $request->title,
            'client_id' => $request->client_id,
            'assigned_to' => $request->assigned_to,
            'workspace' => $workspace,
            'stage' => $request->stage,
            'status' => 'Active',
            'budget' => $request->budget,
            'deadline' => $request->deadline,
            'credentials' => $request->credentials,
        ]);

        $project->load(['client', 'assignee']);

        // 1. In-App Bell Notification + 2. Email Notification to Assigned Employee
        if ($project->assignee) {
            $isMarketing = $project->workspace === 'digital_marketing';
            $typeLabel = $isMarketing ? 'Campaign' : 'Project';
            $detailUrl = route('projects.show', $project->id);

            CrmNotification::create([
                'user_id' => $project->assignee->id,
                'title' => "New {$typeLabel} Assigned",
                'message' => "Admin assigned you '{$project->title}' (Stage: {$project->stage}). Click to view details.",
                'url' => $detailUrl,
                'is_read' => false,
            ]);

            if (!empty($project->assignee->email)) {
                try {
                    Mail::to($project->assignee->email)->send(new WorkAssignedMail(
                        recipientName: $project->assignee->name,
                        heading: "New {$typeLabel} Assigned to You",
                        badgeText: $isMarketing ? 'Digital Marketing' : 'Web Development',
                        itemTitle: $project->title,
                        details: [
                            'Client' => $project->client->name ?? 'N/A',
                            'Stage' => $project->stage,
                            'Deadline' => $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('d M Y') : 'Not specified',
                            'Status' => 'Active',
                        ],
                        actionUrl: $detailUrl,
                        actionLabel: "View {$typeLabel} Full Details"
                    ));
                } catch (\Throwable $e) {
                    // Email config issue hone par bhi CRM smoothly chalega
                }
            }
        }

        return redirect()->route('projects.index')->with('success', 'Assigned successfully! In-app & email notification sent to employee.');
    }

    public function updateStage(Request $request, Project $project)
    {
        $request->validate(['stage' => 'required|string|max:120']);
        $project->update(['stage' => $request->stage]);

        return back()->with('success', 'Stage updated!');
    }

    public function updateStatus(Request $request, Project $project)
    {
        $request->validate(['status' => 'required|string|max:60']);

        $data = ['status' => $request->status];
        if ($request->status === 'Completed' && !$project->completed_at) {
            $data['completed_at'] = now();
        }

        $project->update($data);

        return back()->with('success', "Status updated to {$request->status}!");
    }

    public function updateBudget(Request $request, Project $project)
    {
        $request->validate(['budget' => 'required|numeric|min:0']);
        $project->update(['budget' => $request->budget]);

        return back()->with('success', 'Budget updated!');
    }

    public function updatePortfolio(Request $request, Project $project)
    {
        $request->validate([
            'live_url' => 'nullable|url|max:255',
            'repo_or_report_url' => 'nullable|url|max:255',
            'tech_or_channels' => 'nullable|string|max:255',
            'delivery_summary' => 'nullable|string',
        ]);

        $project->update([
            'status' => 'Completed',
            'completed_at' => $project->completed_at ?? now(),
            'live_url' => $request->live_url,
            'repo_or_report_url' => $request->repo_or_report_url,
            'tech_or_channels' => $request->tech_or_channels,
            'delivery_summary' => $request->delivery_summary,
        ]);

        return redirect()->route('projects.completed')->with('success', 'Project marked completed & portfolio updated!');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return back()->with('success', 'Record deleted successfully.');
    }
}