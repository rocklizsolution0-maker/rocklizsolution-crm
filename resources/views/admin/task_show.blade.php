@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/details.css') }}">
@endpush

@php
    $statusBadge = match ($task->status) {
        'Completed' => 'bg-soft-green',
        'In Progress' => 'bg-soft-blue',
        'In Review' => 'bg-soft-indigo',
        default => 'bg-soft-amber',
    };
@endphp

@section('content')
    <!-- Top Back Bar + Title + Status Pill -->
    <div class="detail-header-bar">
        <div class="detail-header-left">
            <a href="{{ route('tasks.index') }}" class="detail-back-btn" title="Back to Tasks">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="detail-title">{{ $task->title }}</h2>
                <div class="detail-meta-line">
                    <span>Project / Campaign:</span>
                    <a href="{{ route('projects.show', $task->project->id) }}" class="detail-meta-link">
                        {{ $task->project->title }}
                    </a>
                    <span>•</span>
                    <span>Assigned to:</span>
                    @if($task->employee && auth()->user()->role === 'admin')
                        <a href="{{ route('employees.show', $task->employee->id) }}" class="detail-meta-link">
                            {{ $task->employee->name }}
                        </a>
                    @else
                        <strong style="color: #0F294A;">{{ $task->employee->name ?? 'Unassigned' }}</strong>
                    @endif
                </div>
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 10px;">
            <span class="badge {{ $statusBadge }}" style="font-size: 12px; padding: 6px 14px;">
                ● {{ $task->status }}
            </span>
            <button type="button" class="btn-navy" data-bs-toggle="modal" data-bs-target="#detailSubmitModal">
                <i class="fa-solid fa-paper-plane"></i> Update / Submit Work
            </button>
        </div>
    </div>

    <!-- 2-Column Side-by-Side Layout (Pure Custom CSS Grid) -->
    <div class="rk-grid-7-5">
        <!-- Left Column: Task Instructions & Scope -->
        <div class="crm-card">
            <div class="detail-card-title">
                <i class="fa-solid fa-file-lines"></i>
                <span>Task Instructions & Scope</span>
            </div>

            <div class="detail-pills-row">
                <span class="badge bg-soft-blue">{{ $task->work_type }}</span>
                <span class="badge {{ $task->priority === 'High' ? 'bg-soft-amber' : 'bg-soft-blue' }}">
                    Priority: {{ $task->priority }}
                </span>
                <span class="detail-info-chip">
                    Target: <strong>{{ $task->estimated_hours }} Hrs</strong>
                </span>
                <span class="detail-info-chip">
                    Logged: <strong>{{ $task->logged_hours }} Hrs</strong>
                </span>
            </div>

            <div class="detail-scope-box">
                {{ $task->description ?: 'No detailed instructions added for this task.' }}
            </div>

            <div class="detail-deadline-bar">
                <i class="fa-regular fa-clock" style="color: #2563EB;"></i>
                <span>Deadline: <strong
                        style="color: #0F294A;">{{ $task->due_at ? \Carbon\Carbon::parse($task->due_at)->format('d M Y, h:i A') : 'N/A' }}</strong></span>
            </div>
        </div>

        <!-- Right Column: Work Submission Report -->
        <div class="crm-card">
            <div class="detail-card-title">
                <i class="fa-solid fa-circle-check"></i>
                <span>Work Submission Report</span>
            </div>

            @if($task->submission_note)
                <div class="detail-submission-card">
                    <div style="font-size: 12px; font-weight: 700; color: #15803D; margin-bottom: 6px;">
                        <i class="fa-solid fa-check-double"></i> Submitted Summary
                    </div>
                    <p style="font-size: 13px; color: #1E293B; line-height: 1.55; margin-bottom: 12px;">
                        {{ $task->submission_note }}
                    </p>

                    @if($task->submission_link)
                        <a href="{{ $task->submission_link }}" target="_blank" class="btn-navy"
                            style="font-size: 12px; padding: 7px 13px;">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Open Submitted Work Link
                        </a>
                    @endif
                </div>
            @else
                <div class="detail-empty-box">
                    <i class="fa-regular fa-folder-open"
                        style="font-size: 20px; color: #94A3B8; display: block; margin-bottom: 6px;"></i>
                    Employee has not submitted final notes yet.
                </div>
            @endif

            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <button type="button" class="rk-btn-outline" data-bs-toggle="modal" data-bs-target="#detailSubmitModal">
                    <i class="fa-solid fa-pen-to-square"></i> Submit / Edit Work Report
                </button>
                <a href="{{ route('tasks.index') }}" class="rk-btn-light">
                    Back to Tasks Board
                </a>
            </div>
        </div>
    </div>

    <!-- Direct Submit / Update Work Modal -->
    <div class="modal" id="detailSubmitModal">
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
                        <label class="form-label">Work Completion Notes</label>
                        <textarea name="submission_note" class="form-control" rows="3" required
                            placeholder="Summarize completed work...">{{ $task->submission_note }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-navy">Save & Notify</button>
                </div>
            </form>
        </div>
    </div>
@endsection