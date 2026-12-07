<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Client;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Task;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Admin ke liye Web Development aur Digital Marketing workspace switch karega.
     */
    public function switchWorkspace($workspace)
    {
        if (!in_array($workspace, ['web_dev', 'digital_marketing'])) {
            abort(404);
        }

        session(['active_workspace' => $workspace]);

        $label = $workspace === 'digital_marketing'
            ? 'Digital Marketing'
            : 'Web Development';

        return back()->with('success', "Switched to {$label} workspace.");
    }

    /**
     * Dashboard KPIs, Revenue Graph, aur Recent Projects/Tasks load karega.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isAdmin = $user && $user->role === 'admin';

        // Active Workspace determine karein
        $workspace = !$isAdmin
            ? ($user->workspace ?? 'web_dev')
            : session('active_workspace', 'web_dev');

        // Year, Month & Revenue Scope Filters
        $selectedYear = (int) $request->input('year', now()->year);
        $selectedMonth = $request->input('month', 'all');
        $revenueScope = $request->input('rev_scope', 'workspace'); // 'workspace' or 'all'
        $availableYears = range(now()->year - 2, now()->year + 1);
        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // 1. Top 4 KPI Cards
        $totalEmployees = User::where('role', '!=', 'admin')
            ->where('workspace', $workspace)
            ->count();

        $activeClients = Client::count();
        $newLeads = Lead::whereIn('status', ['New', 'New Lead'])->count();

        $projectsQuery = Project::where('workspace', $workspace);
        if (!$isAdmin) {
            $projectsQuery->where('assigned_to', $user->id);
        }
        $activeProjects = (clone $projectsQuery)->where('status', '!=', 'Completed')->count();

        // 2. Revenue Calculations & Monthly Chart Data (Admin)
        $totalRevenue = 0;
        $pendingRevenue = 0;
        $webDevRevenue = 0;
        $dmRevenue = 0;
        $monthlyRevenue = array_fill(0, 12, 0);
        $webDevMonthlyRevenue = array_fill(0, 12, 0);
        $dmMonthlyRevenue = array_fill(0, 12, 0);

        if ($isAdmin) {
            $allYearPayments = Payment::with('project')
                ->where('status', 'Paid')
                ->whereYear('paid_date', $selectedYear)
                ->get();

            foreach ($allYearPayments as $pay) {
                $paidMonth = (int) \Carbon\Carbon::parse($pay->paid_date)->month;
                $mIndex = $paidMonth - 1;
                $ws = $pay->project->workspace ?? 'web_dev';

                if ($ws === 'digital_marketing') {
                    $dmMonthlyRevenue[$mIndex] += (float) $pay->total_amount;
                } else {
                    $webDevMonthlyRevenue[$mIndex] += (float) $pay->total_amount;
                }

                if ($revenueScope === 'all' || $ws === $workspace) {
                    $monthlyRevenue[$mIndex] += (float) $pay->total_amount;
                }

                if ($selectedMonth === 'all' || $paidMonth === (int) $selectedMonth) {
                    if ($ws === 'digital_marketing') {
                        $dmRevenue += (float) $pay->total_amount;
                    } else {
                        $webDevRevenue += (float) $pay->total_amount;
                    }
                }
            }

            $totalRevenue = $revenueScope === 'all'
                ? ($webDevRevenue + $dmRevenue)
                : ($workspace === 'digital_marketing' ? $dmRevenue : $webDevRevenue);

            // Pending balance calculation
            $scopedProjectsQuery = $revenueScope === 'all'
                ? Project::query()
                : Project::where('workspace', $workspace);

            $pendingRevenue = $scopedProjectsQuery
                ->select('id', 'budget')
                ->withSum(['payments as paid_sum' => fn($q) => $q->where('status', 'Paid')], 'total_amount')
                ->get()
                ->sum(function ($proj) {
                    return max(0, (float) $proj->budget - (float) ($proj->paid_sum ?? 0));
                });
        }

        // 3. Task Overview Stats
        $tasksBase = Task::whereHas('project', function ($q) use ($workspace) {
            $q->where('workspace', $workspace);
        });

        if (!$isAdmin) {
            $tasksBase->where('assigned_to', $user->id);
        }

        $taskStatusCounts = (clone $tasksBase)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $tasksTotal = (int) $taskStatusCounts->sum();
        $tasksCompleted = (int) ($taskStatusCounts['Completed'] ?? 0);
        $tasksProgress = (int) ($taskStatusCounts['In Progress'] ?? 0);
        $tasksPending = (int) ($taskStatusCounts['Pending'] ?? 0);
        $completionRate = $tasksTotal > 0 ? round(($tasksCompleted / $tasksTotal) * 100) : 0;

        // 4. Recent Projects & Recent Tasks Lists
        $myProjects = (clone $projectsQuery)->with('client')->latest()->take(5)->get();
        $myTasks = (clone $tasksBase)->with('project')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'workspace',
            'selectedYear',
            'selectedMonth',
            'revenueScope',
            'availableYears',
            'monthLabels',
            'totalEmployees',
            'activeClients',
            'newLeads',
            'activeProjects',
            'totalRevenue',
            'pendingRevenue',
            'webDevRevenue',
            'dmRevenue',
            'monthlyRevenue',
            'webDevMonthlyRevenue',
            'dmMonthlyRevenue',
            'tasksTotal',
            'tasksCompleted',
            'tasksProgress',
            'tasksPending',
            'completionRate',
            'myProjects',
            'myTasks'
        ));
    }
}