@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/projects.css') }}">
@endpush

@php
    $isMarketing = ($workspace ?? session('active_workspace', 'web_dev')) === 'digital_marketing';
    $stages = $isMarketing
        ? ['Strategy & Audit', 'Ad Setup', 'Campaign Live', 'Optimization', 'Reporting']
        : ['Requirement', 'UI/UX Design', 'Development', 'Testing & QA', 'Deployment'];
@endphp

@section('content')
    <div class="rk-page-head">
        <div>
            <h2 class="rk-title">{{ $isMarketing ? 'Digital Marketing Campaigns' : 'Web Development Projects' }}</h2>
            <p class="rk-subtitle">Click any title to view full details, tasks, and billing progress.</p>
        </div>

        @if(auth()->user()->role === 'admin')
            <button type="button" class="btn-navy" data-bs-toggle="modal" data-bs-target="#newProjectModal">
                <i class="fa-solid fa-plus"></i> {{ $isMarketing ? 'New Campaign' : 'New Project' }}
            </button>
        @endif
    </div>

    <div class="crm-card">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>{{ $isMarketing ? 'CAMPAIGN & CLIENT' : 'PROJECT & CLIENT' }}</th>
                        <th>ASSIGNED TO</th>
                        <th>STAGE</th>
                        <th>BUDGET (₹)</th>
                        <th>DEADLINE</th>
                        <th>VAULT</th>
                        <th>STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td>
                                <a href="{{ route('projects.show', $project->id) }}"
                                    style="font-weight: 700; color: #0F294A; display: block;">
                                    {{ $project->title }}
                                </a>
                                <small style="color: #64748B;">{{ $project->client->name ?? 'No Client' }}</small>
                            </td>

                            <td>
                                <span style="font-weight: 600; color: #334155;">
                                    {{ $project->assignee->name ?? 'Unassigned' }}
                                </span>
                            </td>

                            <td>
                                <form action="{{ route('projects.updateStage', $project->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="stage" onchange="this.form.submit()" class="form-select"
                                        style="min-width: 135px; padding: 6px 10px; font-size: 12px; font-weight: 600;">
                                        @foreach($stages as $st)
                                            <option value="{{ $st }}" {{ $project->stage === $st ? 'selected' : '' }}>{{ $st }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>

                            <td>
                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('projects.updateBudget', $project->id) }}" method="POST"
                                        style="display: flex; align-items: center; gap: 6px;">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="budget" value="{{ (int) $project->budget }}" class="form-control"
                                            style="width: 95px; padding: 6px 8px; font-size: 12px; font-weight: 700;">
                                        <button type="submit" class="btn-navy" style="padding: 6px 9px; border-radius: 50%;"
                                            title="Save Budget">
                                            <i class="fa-solid fa-check"></i>
                                        </button>
                                    </form>
                                @else
                                    <strong>₹{{ number_format($project->budget) }}</strong>
                                @endif
                            </td>

                            <td style="font-size: 12px; font-weight: 600; color: #475569;">
                                {{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('d M Y') : 'N/A' }}
                            </td>

                            <td>
                                @if($project->credentials)
                                    <button type="button" class="rk-btn-outline" style="padding: 5px 10px; font-size: 11.5px;"
                                        data-bs-toggle="modal" data-bs-target="#vaultModal{{ $project->id }}">
                                        View Vault
                                    </button>

                                    <div class="modal" id="vaultModal{{ $project->id }}">
                                        <div class="modal-dialog" style="max-width: 440px;">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <span class="modal-title">Access Vault • {{ $project->title }}</span>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <pre
                                                        style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px; font-size: 12.5px; white-space: pre-wrap; color: #0F294A;">{{ $project->credentials }}</pre>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="rk-btn-light"
                                                        data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <span style="font-size: 12px; color: #94A3B8;">Not added</span>
                                @endif
                            </td>

                            <td>
                                <div style="display: flex; align-items: center; gap: 6px;">
                                    <a href="{{ route('projects.show', $project->id) }}" class="rk-btn-light"
                                        style="padding: 6px 9px;" title="View Details">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>

                                    <form action="{{ route('projects.updateStatus', $project->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()" class="form-select"
                                            style="padding: 6px 8px; font-size: 12px; font-weight: 600;">
                                            <option value="Active" {{ $project->status === 'Active' ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="On Hold" {{ $project->status === 'On Hold' ? 'selected' : '' }}>On Hold
                                            </option>
                                            <option value="Completed" {{ $project->status === 'Completed' ? 'selected' : '' }}>
                                                Completed</option>
                                        </select>
                                    </form>

                                    @if(auth()->user()->role === 'admin')
                                        <form action="{{ route('projects.destroy', $project->id) }}" method="POST"
                                            onsubmit="return confirm('Delete this record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rk-btn-danger" style="padding: 6px 9px;" title="Delete">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 28px; color: #64748B;">
                                No active records found. Click <strong>+
                                    {{ $isMarketing ? 'New Campaign' : 'New Project' }}</strong> to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
        <!-- Create New Project / Campaign Modal -->
        <div class="modal" id="newProjectModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <span class="modal-title">{{ $isMarketing ? 'Create New Campaign' : 'Create New Project' }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('projects.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div style="margin-bottom: 14px;">
                                <label class="form-label">{{ $isMarketing ? 'Campaign Title' : 'Project Title' }} *</label>
                                <input type="text" name="title" class="form-control"
                                    placeholder="{{ $isMarketing ? 'e.g. Meta Lead Gen Campaign' : 'e.g. E-Commerce Website' }}"
                                    required>
                            </div>

                            <div class="rk-grid-2" style="margin-bottom: 14px;">
                                <div>
                                    <label class="form-label">Select Client *</label>
                                    <select name="client_id" class="form-select" required>
                                        <option value="">-- Choose Client --</option>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}">{{ $client->name }}
                                                {{ $client->company_name ? '(' . $client->company_name . ')' : '' }}</option>
                                        @endforeach
                                    </select>
                                    @if($clients->isEmpty())
                                        <small style="color: #DC2626; font-size: 11px;">Pehle Clients page se ek client add
                                            karein.</small>
                                    @endif
                                </div>

                                <div>
                                    <label class="form-label">Assign To Employee *</label>
                                    <select name="assigned_to" class="form-select" required>
                                        <option value="">-- Choose Team Member --</option>
                                        @foreach($employees as $emp)
                                            <option value="{{ $emp->id }}">{{ $emp->name }}
                                                ({{ ucfirst(str_replace('_', ' ', $emp->role)) }})</option>
                                        @endforeach
                                    </select>
                                    @if($employees->isEmpty())
                                        <small style="color: #DC2626; font-size: 11px;">Is department mein pehle ek employee add
                                            karein.</small>
                                    @endif
                                </div>
                            </div>

                            <div class="rk-grid-3" style="margin-bottom: 14px;">
                                <div>
                                    <label class="form-label">Initial Stage *</label>
                                    <select name="stage" class="form-select" required>
                                        @foreach($stages as $st)
                                            <option value="{{ $st }}">{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="form-label">Budget (₹) *</label>
                                    <input type="number" name="budget" class="form-control" placeholder="50000" min="0"
                                        required>
                                </div>

                                <div>
                                    <label class="form-label">Deadline</label>
                                    <input type="date" name="deadline" class="form-control">
                                </div>
                            </div>

                            <div>
                                <label class="form-label">Credentials / Access Vault (Optional)</label>
                                <textarea name="credentials" rows="3" class="form-control"
                                    placeholder="Hosting, cPanel, WordPress, or Ad Account login details..."></textarea>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn-navy">
                                <i class="fa-solid fa-check"></i> Save & Assign
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection