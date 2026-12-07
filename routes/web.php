<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendanceController;
use App\Models\CrmNotification;


Route::get('/', function () {
    return view('welcome'); });


// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated CRM Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard & Global Search
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/global-search', [GlobalSearchController::class, 'search'])->name('global.search');

    // Profile & Password Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'updateInfo'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Attendance, Office IP Lock & WFH Approval Workflow (Employee & Shared)
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/clock-in', [AttendanceController::class, 'clockIn'])->name('attendance.clockIn');
    Route::post('/attendance/clock-out', [AttendanceController::class, 'clockOut'])->name('attendance.clockOut');
    Route::post('/attendance/wfh-request', [AttendanceController::class, 'submitWfhRequest'])->name('attendance.wfh.store');

    // Live Polling & Manual Notifications
    Route::get('/notifications/poll', function () {
        $items = CrmNotification::where('user_id', auth()->id())
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($n) {
                return [
                    'id' => $n->id,
                    'title' => $n->title,
                    'message' => $n->message,
                    'is_read' => (bool) $n->is_read,
                    'open_url' => route('notifications.open', $n->id),
                    'time_ago' => $n->created_at->diffForHumans(),
                ];
            });

        $unread = CrmNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json([
            'unread_count' => $unread,
            'notifications' => $items,
        ]);
    })->name('notifications.poll');

    Route::get('/notifications/{id}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::delete('/notifications/clear-read', [NotificationController::class, 'clearRead'])->name('notifications.clearRead');

    // Projects & Completed Showcase (Shared View & Status Updates)
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/completed-projects', [ProjectController::class, 'completed'])->name('projects.completed');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::patch('/projects/{project}/stage', [ProjectController::class, 'updateStage'])->name('projects.updateStage');
    Route::patch('/projects/{project}/status', [ProjectController::class, 'updateStatus'])->name('projects.updateStatus');
    Route::patch('/projects/{project}/portfolio', [ProjectController::class, 'updatePortfolio'])->name('projects.updatePortfolio');

    // Tasks & Work Submissions (Shared)
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
    Route::post('/tasks/{task}/submit', [TaskController::class, 'submitWork'])->name('tasks.submit');

    // Admin-Only Routes
    Route::middleware(['role:admin'])->group(function () {
        // Workspace Switcher (Web Dev <-> Digital Marketing)
        Route::get('/workspace/{workspace}', [DashboardController::class, 'switchWorkspace'])->name('workspace.switch');

        // Admin Attendance Controls (Manual Override, WFH Approval, Office Wi-Fi IPs)
        Route::post('/attendance/mark', [AttendanceController::class, 'markByAdmin'])->name('attendance.mark');
        Route::post('/attendance/wfh/{wfhRequest}/handle', [AttendanceController::class, 'handleWfhRequest'])->name('attendance.wfh.handle');
        Route::post('/attendance/office-ip', [AttendanceController::class, 'storeOfficeIp'])->name('attendance.ip.store');
        Route::delete('/attendance/office-ip/{officeIp}', [AttendanceController::class, 'destroyOfficeIp'])->name('attendance.ip.destroy');

        // Projects Admin CRUD
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::patch('/projects/{project}/budget', [ProjectController::class, 'updateBudget'])->name('projects.updateBudget');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

        // Tasks Admin Creation
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');

        // Employees Directory & 360 Profile
        Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');

        // Clients Directory & 360 Profile
        Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
        Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
        Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
        Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

        // Leads Pipeline (6 Cards + Status Update + Convert)
        Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
        Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
        Route::patch('/leads/{lead}/status', [LeadController::class, 'updateStatus'])->name('leads.updateStatus');
        Route::post('/leads/{lead}/convert', [LeadController::class, 'convertToProject'])->name('leads.convert');

        // Billing, Payments & Invoices
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('/payments/{payment}/invoice', [PaymentController::class, 'invoice'])->name('payments.invoice');
        Route::patch('/payments/{payment}/mark-paid', [PaymentController::class, 'markPaid'])->name('payments.markPaid');
        Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    });
});


// --- TEMPORARY DB MIGRATION ROUTE (Baad mein delete kar dein) ---
Route::get('/run-db-fix', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        return 'Database updated successfully!<br><pre>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
    } catch (\Throwable $e) {
        return 'Error: ' . $e->getMessage();
    }
});