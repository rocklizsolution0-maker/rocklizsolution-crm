@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/details.css') }}">
@endpush

@php
    $isMarketing = $project->workspace === 'digital_marketing';
    $paid = $project->paid_amount;
    $pct = $project->budget > 0 ? min(100, round(($paid / $project->budget) * 100)) : 0;
@endphp

@section('content')
    <div class="detail-header-bar">
        <div class="detail-header-left">
            <a href="{{ route('projects.index') }}" class="detail-back-btn" title="Back to Projects">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <h2 class="detail-title">{{ $project->title }}</h2>
                    <span class="badge {{ $project->status === 'Completed' ? 'bg-soft-green' : 'bg-soft-blue' }}">
                        {{ $project->status }}
                    </span>
                </div>
                <div class="detail-meta-line">
                    <span>Client:</span>
                    @if($project->client && auth()->user()->role === 'admin')
                        <a href="{{ route('clients.show', $project->client->id) }}"
                            class="detail-meta-link">{{ $project->client->name }}</a>
                    @else
                        <strong style="color: #0F294A;">{{ $project->client->name ?? 'N/A' }}</strong>
                    @endif
                    <span>•</span>
                    <span>Stage: <strong style="color: #0F294A;">{{ $project->stage }}</strong></span>
                    <span>•</span>
                    <span>Deadline: <strong
                            style="color: #0F294A;">{{ $project->deadline ? \Carbon\Carbon::parse($project->deadline)->format('d M Y') : 'N/A' }}</strong></span>
                </div>
            </div>
        </div>

        @if($project->live_url)
            <a href="{{ $project->live_url }}" target="_blank" class="btn-navy">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> Visit Live Link
            </a>
        @endif
    </div>

    <div class="{{ auth()->user()->role === 'admin' ? 'rk-grid-2' : '' }}">
        <!-- Delivery & Vault Card -->
        <div class="crm-card">
            <div class="detail-card-title">
                <i class="fa-solid fa-circle-info"></i>
                <span>{{ $isMarketing ? 'Campaign & Delivery Info' : 'Project & Delivery Info' }}</span>
            </div>

            <div class="detail-pills-row">
                <span class="detail-info-chip">
                    Lead:
                    @if($project->assignee && auth()->user()->role === 'admin')
                        <a href="{{ route('employees.show', $project->assignee->id) }}"
                            class="detail-meta-link">{{ $project->assignee->name }}</a>
                    @else
                        <strong>{{ $project->assignee->name ?? 'Unassigned' }}</strong>
                    @endif
                </span>
                @if($project->tech_or_channels)
                    <span class="detail-info-chip">
                        {{ $isMarketing ? 'Channels:' : 'Tech Stack:' }} <strong>{{ $project->tech_or_channels }}</strong>
                    </span>
                @endif
            </div>

            @if($project->delivery_summary)
                <div class="detail-scope-box">
                    <strong>Delivery Summary:</strong><br>{{ $project->delivery_summary }}
                </div>
            @endif

            @if($project->decrypted_credentials)
                <div style="margin-top: 12px;">
                    <div style="font-size: 12px; font-weight: 700; color: #0F294A;">
                        <i class="fa-solid fa-key" style="color: #2563EB;"></i> Credentials Vault:
                    </div>
                    <pre class="detail-vault-pre">{{ $project->decrypted_credentials }}</pre>
                </div>
            @endif
        </div>

        <!-- Billing & Payment Progress (Admin Only) -->
        @if(auth()->user()->role === 'admin')
            <div class="crm-card">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid #F1F5F9;">
                    <span style="font-size: 15px; font-weight: 800; color: #0F294A;">
                        <i class="fa-solid fa-file-invoice-dollar" style="color: #2563EB; margin-right: 6px;"></i> Billing &
                        Payment Progress
                    </span>
                    <a href="{{ route('payments.index') }}" class="rk-btn-outline">+ Record Payment</a>
                </div>

                <div class="rk-grid-3" style="margin-bottom: 14px;">
                    <div>
                        <div style="font-size: 11.5px; color: #64748B;">Total Budget</div>
                        <div style="font-size: 20px; font-weight: 800; color: #0F294A;">₹{{ number_format($project->budget) }}
                        </div>
                    </div>
                    <div>
                        <div style="font-size: 11.5px; color: #64748B;">Received</div>
                        <div style="font-size: 20px; font-weight: 800; color: #15803D;">₹{{ number_format($paid) }}</div>
                    </div>
                    <div>
                        <div style="font-size: 11.5px; color: #64748B;">Pending</div>
                        <div style="font-size: 20px; font-weight: 800; color: #DC2626;">
                            ₹{{ number_format($project->pending_amount) }}</div>
                    </div>
                </div>

                <div
                    style="width: 100%; height: 8px; background: #E2E8F0; border-radius: 999px; overflow: hidden; margin-bottom: 16px;">
                    <div style="height: 100%; width: {{ $pct }}%; background: linear-gradient(90deg, #3B82F6, #1D4ED8);"></div>
                </div>

                <div style="font-size: 12px; font-weight: 700; color: #64748B; margin-bottom: 8px;">
                    Payment History ({{ $project->payments->count() }})
                </div>
                @forelse($project->payments as $pay)
                    <div
                        style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #F1F5F9; font-size: 12.5px;">
                        <span>{{ $pay->invoice_number }} - {{ $pay->milestone_title }}</span>
                        <strong style="color: #15803D;">₹{{ number_format($pay->total_amount) }}</strong>
                    </div>
                @empty
                    <div style="font-size: 12.5px; color: #94A3B8;">No payments recorded yet.</div>
                @endforelse
            </div>
        @endif
    </div>

    <!-- Project Tasks List -->
    <div class="crm-card">
        <div class="detail-card-title">
            <i class="fa-solid fa-list-check"></i>
            <span>Tasks Under This {{ $isMarketing ? 'Campaign' : 'Project' }} ({{ $project->tasks->count() }})</span>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Assigned Employee</th>
                        <th>Hours</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($project->tasks as $t)
                        <tr>
                            <td><a href="{{ route('tasks.show', $t->id) }}" class="detail-meta-link">{{ $t->title }}</a></td>
                            <td style="font-weight: 600;">{{ $t->employee->name ?? 'N/A' }}</td>
                            <td style="font-weight: 700; color: #1D4ED8;">{{ $t->logged_hours }} / {{ $t->estimated_hours }} Hrs
                            </td>
                            <td><span class="badge bg-soft-blue">{{ $t->status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 24px; color: #64748B;">No tasks created yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection