@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tasks.css') }}">
@endpush

@php
    $isMarketing = ($workspace ?? session('active_workspace', 'web_dev')) === 'digital_marketing';
    $isAdmin = auth()->user()->role === 'admin';
    $projectList = ($projects && $projects->count() > 0)
        ? $projects
        : \App\Models\Project::latest()->get();
@endphp

@section('content')
    <div class="rk-page-head">
        <div>
            <h2 class="rk-title">{{ $isMarketing ? 'Digital Marketing Tasks & Submissions' : 'Tasks & Work Submission' }}
            </h2>
            <p class="rk-subtitle">
                {{ $isAdmin ? 'Track live task status (Pending, In Progress, Completed) and review submitted work.' : 'Manage your assigned tasks, log hours, and submit completed work to Admin.' }}
            </p>
        </div>

        @if($isAdmin)
            <button type="button" class="btn-navy" data-bs-toggle="modal" data-bs-target="#assignTaskModal">
                <i class="fa-solid fa-plus"></i> Assign Task
            </button>
        @endif
    </div>

    <!-- 4 Horizontal KPI Cards (Pure Custom CSS Grid) -->
    <div class="task-kpi-strip">
        <div class="task-kpi-box kpi-pending">
            <div>
                <div class="task-kpi-text">Pending</div>
                <div class="task-kpi-num">{{ $pendingCount }}</div>
            </div>
            <div class="task-kpi-icon kpi-icon-amber">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
        </div>

        <div class="task-kpi-box kpi-progress">
            <div>
                <div class="task-kpi-text">In Progress</div>
                <div class="task-kpi-num" style="color: #2563EB;">{{ $progressCount }}</div>
            </div>
            <div class="task-kpi-icon kpi-icon-blue">
                <i class="fa-solid fa-spinner"></i>
            </div>
        </div>

        <div class="task-kpi-box kpi-review">
            <div>
                <div class="task-kpi-text">In Review</div>
                <div class="task-kpi-num">{{ $reviewCount }}</div>
            </div>
            <div class="task-kpi-icon kpi-icon-navy">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
        </div>

        <div class="task-kpi-box kpi-completed">
            <div>
                <div class="task-kpi-text">Completed</div>
                <div class="task-kpi-num" style="color: #15803D;">{{ $completedCount }}</div>
            </div>
            <div class="task-kpi-icon kpi-icon-green">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>
    </div>

    <!-- Tasks List Card -->
    <div class="crm-card p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Task & {{ $isMarketing ? 'Campaign' : 'Project' }}</th>
                        <th>Assigned To</th>
                        <th>Type & Priority</th>
                        <th>Hours (Logged / Est.)</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr>
                            <td>
                                <a href="{{ route('tasks.show', $task->id) }}" class="task-title-link">
                                    {{ $task->title }}
                                </a>
                                <div class="task-proj-sub">{{ $task->project->title ?? 'N/A' }}</div>
                            </td>
                            <td>
                                @if($task->employee)
                                    <div class="task-emp-pill">
                                        <span class="task-emp-avatar">{{ strtoupper(substr($task->employee->name, 0, 1)) }}</span>
                                        <span>{{ $task->employee->name }}</span>
                                    </div>
                                @else
                                    <span style="color: #94A3B8;">Unassigned</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-soft-blue">{{ $task->work_type }}</span>
                                <span class="badge {{ $task->priority === 'High' ? 'bg-soft-amber' : 'bg-soft-blue' }}">
                                    {{ $task->priority }}
                                </span>
                            </td>
                            <td>
                                <span class="task-hours-pill">
                                    <i class="fa-regular fa-clock"></i>
                                    {{ $task->logged_hours }} / {{ $task->estimated_hours }} Hrs
                                </span>
                            </td>
                            <td style="font-size: 12px; color: #64748B; white-space: nowrap;">
                                {{ $task->due_at ? \Carbon\Carbon::parse($task->due_at)->format('d M Y, h:i A') : 'N/A' }}
                            </td>
                            <td>
                                <form action="{{ route('tasks.updateStatus', $task->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="task-status-select">
                                        @foreach(['Pending', 'In Progress', 'In Review', 'Completed'] as $st)
                                            <option value="{{ $st }}" {{ $task->status === $st ? 'selected' : '' }}>
                                                {{ $st }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td style="text-align: right;">
                                <div class="task-actions-wrap">
                                    <a href="{{ route('tasks.show', $task->id) }}" class="rk-btn-light"
                                        title="View Full Details">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                    <button type="button" class="rk-btn-outline" data-bs-toggle="modal"
                                        data-bs-target="#submitTaskModal{{ $task->id }}">
                                        <i class="fa-solid fa-paper-plane"></i> Submit
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 32px; color: #64748B;">
                                No tasks assigned in this workspace yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Work Submission Modals -->
    @foreach($tasks as $task)
        <div class="modal" id="submitTaskModal{{ $task->id }}">
            <div class="modal-dialog">
                <form action="{{ route('tasks.submit', $task->id) }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <span class="modal-title">Submit Work: {{ $task->title }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="rk-grid-2" style="margin-bottom: 14px;">
                            <div>
                                <label class="form-label">Update Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="In Progress" {{ $task->status === 'In Progress' ? 'selected' : '' }}>In
                                        Progress</option>
                                    <option value="In Review" {{ $task->status === 'In Review' ? 'selected' : '' }}>In Review
                                    </option>
                                    <option value="Completed" {{ $task->status === 'Completed' ? 'selected' : '' }}>Completed
                                    </option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Total Logged Hours</label>
                                <input type="number" step="0.5" min="0" name="logged_hours" value="{{ $task->logged_hours }}"
                                    class="form-control" required>
                            </div>
                        </div>

                        <div style="margin-bottom: 14px;">
                            <label class="form-label">Work Link / Live URL / Report Link (Optional)</label>
                            <input type="url" name="submission_link" value="{{ $task->submission_link }}" class="form-control"
                                placeholder="https://...">
                        </div>

                        <div>
                            <label class="form-label">Work Completion Notes (Notifies Admin)</label>
                            <textarea name="submission_note" class="form-control" rows="3" required
                                placeholder="Write summary of completed work...">{{ $task->submission_note }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-navy">Submit & Notify Admin</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    <!-- Admin Assign Task Modal -->
    @if($isAdmin)
        <div class="modal" id="assignTaskModal">
            <div class="modal-dialog">
                <form action="{{ route('tasks.store') }}" method="POST" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <span class="modal-title">Assign New {{ $isMarketing ? 'Marketing' : 'Development' }} Task</span>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div style="margin-bottom: 14px;">
                            <label class="form-label">Task Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Build Razorpay Checkout API"
                                required>
                        </div>

                        <div class="rk-grid-2" style="margin-bottom: 14px;">
                            <div>
                                <label class="form-label">Select {{ $isMarketing ? 'Campaign' : 'Project' }}</label>
                                <select name="project_id" class="form-select" required>
                                    <option value="">-- Select {{ $isMarketing ? 'Campaign' : 'Project' }} --</option>
                                    @foreach($projectList as $proj)
                                        <option value="{{ $proj->id }}">{{ $proj->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Assign To</label>
                                <select name="assigned_to" class="form-select" required>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}">{{ $emp->name }}
                                            ({{ ucfirst(str_replace('_', ' ', $emp->role)) }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="rk-grid-3" style="margin-bottom: 14px;">
                            <div>
                                <label class="form-label">Work Type</label>
                                <input type="text" name="work_type" class="form-control"
                                    placeholder="{{ $isMarketing ? 'SEO / Meta Ads' : 'Backend / UI' }}" required>
                            </div>
                            <div>
                                <label class="form-label">Priority</label>
                                <select name="priority" class="form-select">
                                    <option value="Medium">Medium</option>
                                    <option value="High">High</option>
                                    <option value="Low">Low</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Est. Hours</label>
                                <input type="number" step="0.5" min="0.5" name="estimated_hours" value="4" class="form-control"
                                    required>
                            </div>
                        </div>

                        <div style="margin-bottom: 14px;">
                            <label class="form-label">Due Date & Time</label>
                            <input type="datetime-local" name="due_at" class="form-control" required>
                        </div>

                        <div>
                            <label class="form-label">Task Instructions</label>
                            <textarea name="description" class="form-control" rows="3"
                                placeholder="Detailed scope or requirements..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-navy">Assign & Notify Employee</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection