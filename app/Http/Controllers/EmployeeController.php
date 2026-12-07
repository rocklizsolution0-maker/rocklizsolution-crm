<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        $workspace = session('active_workspace', 'web_dev');

        $employees = User::where('role', '!=', 'admin')
            ->where('workspace', $workspace)
            ->with(['todayAttendance', 'todayWfhRequest'])
            ->withCount(['assignedProjects', 'assignedTasks'])
            ->latest()
            ->get();

        return view('admin.employees', compact('employees', 'workspace'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|string|max:80',
            'password' => 'required|min:6',
        ]);

        $workspace = session('active_workspace', 'web_dev');

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'workspace' => $workspace,
            'password' => Hash::make($request->password),
            'is_online' => false,
            'total_logged_seconds' => 0,
        ]);

        return back()->with('success', 'Team member account created successfully!');
    }

    public function show(User $employee)
    {
        if ($employee->role === 'admin') {
            abort(404);
        }

        $employee->load(['assignedProjects.client', 'assignedTasks.project', 'todayAttendance', 'todayWfhRequest']);

        $projects = $employee->assignedProjects;
        $tasks = $employee->assignedTasks;

        $completedTasksCount = $tasks->where('status', 'Completed')->count();
        $activeTasksCount = $tasks->where('status', '!=', 'Completed')->count();
        $taskLoggedHours = $tasks->sum('logged_hours');

        return view('admin.employee_show', compact(
            'employee',
            'projects',
            'tasks',
            'completedTasksCount',
            'activeTasksCount',
            'taskLoggedHours'
        ));
    }
}