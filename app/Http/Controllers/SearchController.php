<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\Client;
use App\Models\Lead;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $q = trim($request->input('q', ''));

        if (strlen($q) < 1) {
            return response()->json(['results' => []]);
        }

        $user = Auth::user();
        $results = [];

        if ($user->role === 'admin') {
            // 1. Projects / Campaigns -> Opens Project Detail Page
            $projects = Project::with('client')
                ->where('title', 'like', "%{$q}%")
                ->orWhere('stage', 'like', "%{$q}%")
                ->take(4)->get();

            foreach ($projects as $p) {
                $dept = $p->workspace === 'digital_marketing' ? 'Campaign' : 'Project';
                $results[] = [
                    'category' => $dept,
                    'title' => $p->title,
                    'subtitle' => 'Client: ' . ($p->client->name ?? 'N/A') . ' • ' . $p->status,
                    'url' => route('projects.show', $p->id),
                    'icon' => $p->workspace === 'digital_marketing' ? 'fa-solid fa-bullhorn' : 'fa-regular fa-folder-open',
                    'badge' => 'bg-soft-blue text-primary',
                ];
            }

            // 2. Tasks -> Opens Task Detail Page
            $tasks = Task::with(['project', 'employee'])
                ->where('title', 'like', "%{$q}%")
                ->orWhere('work_type', 'like', "%{$q}%")
                ->orWhere('status', 'like', "%{$q}%")
                ->take(4)->get();

            foreach ($tasks as $t) {
                $results[] = [
                    'category' => 'Task',
                    'title' => $t->title,
                    'subtitle' => ($t->project->title ?? 'Project') . ' • ' . ($t->employee->name ?? 'Unassigned') . ' (' . $t->status . ')',
                    'url' => route('tasks.show', $t->id),
                    'icon' => 'fa-solid fa-list-check',
                    'badge' => 'bg-soft-indigo text-primary',
                ];
            }

            // 3. Employees -> Opens Employee 360° Profile Page
            $employees = User::where('role', '!=', 'admin')
                ->where(function ($query) use ($q) {
                    $query->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('role', 'like', "%{$q}%")
                        ->orWhere('designation', 'like', "%{$q}%");
                })
                ->take(4)->get();

            foreach ($employees as $emp) {
                $dept = $emp->workspace === 'digital_marketing' ? 'Digital Marketing' : 'Web Dev';
                $results[] = [
                    'category' => 'Employee',
                    'title' => $emp->name,
                    'subtitle' => $dept . ' • ' . ucfirst($emp->role) . ' (' . $emp->email . ')',
                    'url' => route('employees.show', $emp->id),
                    'icon' => 'fa-solid fa-user-tie',
                    'badge' => 'bg-soft-green text-success',
                ];
            }

            // 4. Clients -> Opens Client 360° Profile Page
            $clients = Client::where('name', 'like', "%{$q}%")
                ->orWhere('company_name', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->take(4)->get();

            foreach ($clients as $c) {
                $results[] = [
                    'category' => 'Client',
                    'title' => $c->name,
                    'subtitle' => ($c->company_name ?? 'Individual') . ' • ' . ($c->phone ?? $c->email),
                    'url' => route('clients.show', $c->id),
                    'icon' => 'fa-regular fa-building',
                    'badge' => 'bg-soft-amber text-warning',
                ];
            }

            // 5. Leads
            $leads = Lead::where('client_name', 'like', "%{$q}%")
                ->orWhere('project_type', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->take(3)->get();

            foreach ($leads as $l) {
                $results[] = [
                    'category' => 'Lead',
                    'title' => $l->client_name . ' - ' . $l->project_type,
                    'subtitle' => 'Est. Budget: ₹' . number_format($l->estimated_budget) . ' • ' . $l->status,
                    'url' => route('leads.index'),
                    'icon' => 'fa-solid fa-bullseye',
                    'badge' => 'bg-soft-amber text-dark',
                ];
            }

            // 6. Invoices -> Opens Printable Invoice Directly
            $payments = Payment::with('project')
                ->where('invoice_number', 'like', "%{$q}%")
                ->orWhere('milestone_title', 'like', "%{$q}%")
                ->take(3)->get();

            foreach ($payments as $pay) {
                $results[] = [
                    'category' => 'Invoice',
                    'title' => $pay->invoice_number . ' (' . $pay->milestone_title . ')',
                    'subtitle' => ($pay->project->title ?? '') . ' • ₹' . number_format($pay->total_amount) . ' (' . $pay->status . ')',
                    'url' => route('payments.invoice', $pay->id),
                    'icon' => 'fa-solid fa-file-invoice-dollar',
                    'badge' => 'bg-soft-green text-success',
                ];
            }
        } else {
            // Employee Role: Sirf apne assigned Projects & Tasks ke Detail Pages
            $projects = Project::with('client')
                ->where(function ($query) use ($user) {
                    $query->where('assigned_to', $user->id)
                        ->orWhereHas('tasks', fn($tq) => $tq->where('assigned_to', $user->id));
                })
                ->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                        ->orWhere('stage', 'like', "%{$q}%");
                })
                ->take(5)->get();

            foreach ($projects as $p) {
                $results[] = [
                    'category' => 'My Project',
                    'title' => $p->title,
                    'subtitle' => 'Stage: ' . $p->stage . ' • ' . $p->status,
                    'url' => route('projects.show', $p->id),
                    'icon' => 'fa-regular fa-folder-open',
                    'badge' => 'bg-soft-blue text-primary',
                ];
            }

            $tasks = Task::with('project')
                ->where('assigned_to', $user->id)
                ->where(function ($query) use ($q) {
                    $query->where('title', 'like', "%{$q}%")
                        ->orWhere('work_type', 'like', "%{$q}%")
                        ->orWhere('status', 'like', "%{$q}%");
                })
                ->take(5)->get();

            foreach ($tasks as $t) {
                $results[] = [
                    'category' => 'My Task',
                    'title' => $t->title,
                    'subtitle' => ($t->project->title ?? '') . ' • ' . $t->status,
                    'url' => route('tasks.show', $t->id),
                    'icon' => 'fa-solid fa-list-check',
                    'badge' => 'bg-soft-indigo text-primary',
                ];
            }
        }

        return response()->json(['results' => $results]);
    }
}