<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\Client;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlobalSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = trim($request->input('q', ''));

        if (strlen($query) < 1) {
            return response()->json(['results' => []]);
        }

        $user = Auth::user();
        $isAdmin = $user && $user->role === 'admin';
        $results = [];

        // 1. Search Projects & Campaigns
        $projectsQuery = Project::with('client')
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                    ->orWhere('stage', 'LIKE', "%{$query}%");
            });

        if (!$isAdmin) {
            $projectsQuery->where('assigned_to', $user->id);
        }

        foreach ($projectsQuery->take(4)->get() as $project) {
            $results[] = [
                'title' => $project->title,
                'category' => $project->workspace === 'digital_marketing' ? 'Campaign' : 'Project',
                'subtitle' => ($project->client->name ?? 'Client') . ' • ' . $project->stage,
                'url' => route('projects.show', $project->id),
                'icon' => 'fa-solid fa-folder-open',
                'badge' => 'bg-soft-blue',
            ];
        }

        // 2. Search Tasks
        $tasksQuery = Task::with('project')
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                    ->orWhere('work_type', 'LIKE', "%{$query}%");
            });

        if (!$isAdmin) {
            $tasksQuery->where('assigned_to', $user->id);
        }

        foreach ($tasksQuery->take(4)->get() as $task) {
            $results[] = [
                'title' => $task->title,
                'category' => 'Task',
                'subtitle' => ($task->project->title ?? 'Project') . ' • ' . $task->status,
                'url' => route('tasks.show', $task->id),
                'icon' => 'fa-solid fa-list-check',
                'badge' => 'bg-soft-indigo',
            ];
        }

        // 3. Admin-Only Search: Clients, Employees & Invoices
        if ($isAdmin) {
            // Clients
            $clients = Client::where('name', 'LIKE', "%{$query}%")
                ->orWhere('company_name', 'LIKE', "%{$query}%")
                ->orWhere('email', 'LIKE', "%{$query}%")
                ->take(3)
                ->get();

            foreach ($clients as $client) {
                $results[] = [
                    'title' => $client->name,
                    'category' => 'Client',
                    'subtitle' => $client->company_name ?: $client->email,
                    'url' => route('clients.show', $client->id),
                    'icon' => 'fa-regular fa-building',
                    'badge' => 'bg-soft-green',
                ];
            }

            // Employees
            $employees = User::where('role', '!=', 'admin')
                ->where(function ($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                        ->orWhere('email', 'LIKE', "%{$query}%");
                })
                ->take(3)
                ->get();

            foreach ($employees as $emp) {
                $results[] = [
                    'title' => $emp->name,
                    'category' => 'Employee',
                    'subtitle' => ucfirst(str_replace('_', ' ', $emp->role)),
                    'url' => route('employees.show', $emp->id),
                    'icon' => 'fa-solid fa-user-tie',
                    'badge' => 'bg-soft-blue',
                ];
            }

            // Invoices / Payments
            $payments = Payment::with('project')
                ->where('invoice_number', 'LIKE', "%{$query}%")
                ->orWhere('milestone_title', 'LIKE', "%{$query}%")
                ->take(3)
                ->get();

            foreach ($payments as $pay) {
                $results[] = [
                    'title' => $pay->invoice_number . ' - ' . $pay->milestone_title,
                    'category' => 'Invoice',
                    'subtitle' => ($pay->project->title ?? 'Project') . ' • ₹' . number_format($pay->total_amount),
                    'url' => route('payments.invoice', $pay->id),
                    'icon' => 'fa-solid fa-file-invoice-dollar',
                    'badge' => 'bg-soft-amber',
                ];
            }
        }

        return response()->json(['results' => $results]);
    }
}