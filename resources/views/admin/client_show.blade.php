@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/details.css') }}">
@endpush

@section('content')
    <div class="detail-header-bar">
        <div class="detail-header-left">
            <a href="{{ route('clients.index') }}" class="detail-back-btn" title="Back to Clients">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="detail-title">{{ $client->name }}</h2>
                <div class="detail-meta-line">
                    <span>{{ $client->company_name ?? 'Individual Client' }}</span>
                    <span>•</span>
                    <span>{{ $client->email }}</span>
                    @if($client->phone)
                        <span>•</span>
                        <span>{{ $client->phone }}</span>
                    @endif
                </div>
            </div>
        </div>

        @if($client->gst_number)
            <span class="badge bg-soft-blue" style="font-size: 12px; padding: 6px 14px;">
                GSTIN: {{ $client->gst_number }}
            </span>
        @endif
    </div>

    <!-- 3 Horizontal Client Financial Summary Cards -->
    <div class="rk-grid-3">
        <div class="crm-card">
            <div style="font-size: 12px; font-weight: 600; color: #64748B; margin-bottom: 6px;">Total Contract Value</div>
            <div style="font-size: 28px; font-weight: 800; color: #0F294A; line-height: 1.1; margin-bottom: 4px;">
                ₹{{ number_format($totalBudget) }}
            </div>
            <div style="font-size: 12px; color: #64748B;">Across {{ $client->projects->count() }} projects/campaigns</div>
        </div>

        <div class="crm-card">
            <div style="font-size: 12px; font-weight: 600; color: #64748B; margin-bottom: 6px;">Total Paid by Client</div>
            <div style="font-size: 28px; font-weight: 800; color: #15803D; line-height: 1.1; margin-bottom: 4px;">
                ₹{{ number_format($totalCollected) }}
            </div>
            <div style="font-size: 12px; color: #15803D; font-weight: 600;">Verified received payments</div>
        </div>

        <div class="crm-card">
            <div style="font-size: 12px; font-weight: 600; color: #64748B; margin-bottom: 6px;">Remaining Pending Balance
            </div>
            <div style="font-size: 28px; font-weight: 800; color: #DC2626; line-height: 1.1; margin-bottom: 4px;">
                ₹{{ number_format($totalPending) }}
            </div>
            <div style="font-size: 12px; color: #64748B;">Due balance</div>
        </div>
    </div>

    <!-- All Client Projects & Campaigns -->
    <div class="crm-card">
        <div class="detail-card-title">
            <i class="fa-solid fa-briefcase"></i>
            <span>All Projects & Campaigns for {{ $client->name }}</span>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Department</th>
                        <th>Lead</th>
                        <th>Budget</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($client->projects as $proj)
                        <tr>
                            <td><a href="{{ route('projects.show', $proj->id) }}"
                                    class="detail-meta-link">{{ $proj->title }}</a></td>
                            <td>
                                <span
                                    class="badge {{ $proj->workspace === 'digital_marketing' ? 'bg-soft-green' : 'bg-soft-blue' }}">
                                    {{ $proj->workspace === 'digital_marketing' ? 'Digital Marketing' : 'Web Development' }}
                                </span>
                            </td>
                            <td style="font-weight: 600;">{{ $proj->assignee->name ?? 'Unassigned' }}</td>
                            <td style="font-weight: 800; color: #0F294A;">₹{{ number_format($proj->budget) }}</td>
                            <td><span class="badge bg-soft-blue">{{ $proj->status }}</span></td>
                            <td style="text-align: right;">
                                <a href="{{ route('projects.show', $proj->id) }}" class="rk-btn-outline">View Details</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 24px; color: #64748B;">No projects linked to
                                this client yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection