@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/directory.css') }}">
@endpush

@section('content')
    <div class="rk-page-head">
        <div>
            <h2 class="rk-title">Sales & Agency Leads</h2>
            <p class="rk-subtitle">Track incoming inquiries by stage and convert qualified leads into projects.</p>
        </div>
        <button type="button" class="btn-navy" data-bs-toggle="modal" data-bs-target="#addLeadModal">
            <i class="fa-solid fa-plus"></i> Add New Lead
        </button>
    </div>

    <!-- 6 Clickable Lead Status Cards (Using Existing rk-grid-3 & crm-card) -->
    <div class="rk-grid-3" style="margin-bottom: 22px;">
        <a href="{{ route('leads.index', ['status' => 'All']) }}" class="crm-card"
            style="{{ $selectedStatus === 'All' ? 'border-color: #2563EB; background: #EFF6FF;' : '' }}">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <span style="font-size: 12.5px; font-weight: 600; color: #64748B;">Total Leads</span>
                <span class="badge bg-soft-blue"><i class="fa-solid fa-layer-group"></i></span>
            </div>
            <div style="font-size: 26px; font-weight: 800; color: #0F294A;">{{ $totalLeadsCount }}</div>
        </a>

        <a href="{{ route('leads.index', ['status' => 'New Lead']) }}" class="crm-card"
            style="{{ $selectedStatus === 'New Lead' ? 'border-color: #2563EB; background: #EFF6FF;' : '' }}">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <span style="font-size: 12.5px; font-weight: 600; color: #64748B;">New Leads</span>
                <span class="badge bg-soft-blue"><i class="fa-solid fa-bolt"></i></span>
            </div>
            <div style="font-size: 26px; font-weight: 800; color: #1D4ED8;">{{ $newLeadsCount }}</div>
        </a>

        <a href="{{ route('leads.index', ['status' => 'Contacted']) }}" class="crm-card"
            style="{{ $selectedStatus === 'Contacted' ? 'border-color: #2563EB; background: #EFF6FF;' : '' }}">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <span style="font-size: 12.5px; font-weight: 600; color: #64748B;">Contacted Leads</span>
                <span class="badge bg-soft-amber"><i class="fa-solid fa-phone"></i></span>
            </div>
            <div style="font-size: 26px; font-weight: 800; color: #B45309;">{{ $contactedLeadsCount }}</div>
        </a>

        <a href="{{ route('leads.index', ['status' => 'Interested']) }}" class="crm-card"
            style="{{ $selectedStatus === 'Interested' ? 'border-color: #2563EB; background: #EFF6FF;' : '' }}">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <span style="font-size: 12.5px; font-weight: 600; color: #64748B;">Interested Leads</span>
                <span class="badge bg-soft-blue"><i class="fa-solid fa-handshake"></i></span>
            </div>
            <div style="font-size: 26px; font-weight: 800; color: #0F294A;">{{ $interestedLeadsCount }}</div>
        </a>

        <a href="{{ route('leads.index', ['status' => 'Converted']) }}" class="crm-card"
            style="{{ $selectedStatus === 'Converted' ? 'border-color: #2563EB; background: #EFF6FF;' : '' }}">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <span style="font-size: 12.5px; font-weight: 600; color: #64748B;">Converted Leads</span>
                <span class="badge bg-soft-green"><i class="fa-solid fa-circle-check"></i></span>
            </div>
            <div style="font-size: 26px; font-weight: 800; color: #15803D;">{{ $convertedLeadsCount }}</div>
        </a>

        <a href="{{ route('leads.index', ['status' => 'Lost']) }}" class="crm-card"
            style="{{ $selectedStatus === 'Lost' ? 'border-color: #2563EB; background: #EFF6FF;' : '' }}">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                <span style="font-size: 12.5px; font-weight: 600; color: #64748B;">Lost Leads</span>
                <span class="badge bg-soft-amber" style="background: #FEE2E2; color: #B91C1C;"><i
                        class="fa-solid fa-circle-xmark"></i></span>
            </div>
            <div style="font-size: 26px; font-weight: 800; color: #B91C1C;">{{ $lostLeadsCount }}</div>
        </a>
    </div>

    <!-- Leads Table (Using Existing crm-card & table-custom) -->
    <div class="crm-card p-0">
        <div
            style="display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-bottom: 1px solid #E2E8F0;">
            <h4 style="font-size: 16px; font-weight: 800; color: #0F294A;">
                {{ $selectedStatus === 'All' ? 'All Leads' : $selectedStatus }} ({{ $leads->count() }})
            </h4>
            @if($selectedStatus !== 'All')
                <a href="{{ route('leads.index') }}" class="rk-btn-light">Show All</a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Lead & Contact</th>
                        <th>Service & Status</th>
                        <th>Est. Budget</th>
                        <th>Update Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $lead)
                        @php
                            $normalizedStatus = $lead->status === 'New' ? 'New Lead' : $lead->status;
                            $badgeClass = match ($normalizedStatus) {
                                'Converted' => 'bg-soft-green',
                                'Contacted' => 'bg-soft-amber',
                                default => 'bg-soft-blue',
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="dir-entity-row">
                                    <span class="dir-avatar">{{ strtoupper(substr($lead->client_name, 0, 2)) }}</span>
                                    <div>
                                        <div style="font-weight: 700; color: #0F294A;">{{ $lead->client_name }}</div>
                                        @if($lead->email)
                                            <div style="font-size: 11.5px; color: #64748B;">{{ $lead->email }}</div>
                                        @endif
                                        <div style="font-size: 11.5px; color: #64748B;">{{ $lead->phone ?? 'N/A' }}</div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div style="font-weight: 700; color: #0F294A; margin-bottom: 4px;">{{ $lead->project_type }}
                                </div>
                                <span class="badge {{ $badgeClass }}" @if($normalizedStatus === 'Lost')
                                style="background: #FEE2E2; color: #B91C1C;" @endif>
                                    {{ $normalizedStatus }}
                                </span>
                            </td>

                            <td style="font-weight: 800; color: #0F294A;">
                                ₹{{ number_format($lead->estimated_budget ?? 0) }}
                            </td>

                            <td>
                                <form action="{{ route('leads.updateStatus', $lead->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="form-select"
                                        style="width: auto; padding: 6px 10px; font-size: 12px; font-weight: 600;">
                                        @foreach(['New Lead', 'Contacted', 'Interested', 'Converted', 'Lost'] as $st)
                                            <option value="{{ $st }}" {{ $normalizedStatus === $st ? 'selected' : '' }}>
                                                {{ $st }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>

                            <td style="text-align: right;">
                                @if($normalizedStatus !== 'Converted')
                                    <form action="{{ route('leads.convert', $lead->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="rk-btn-outline">
                                            <i class="fa-solid fa-arrow-right-arrow-left"></i> Convert to Project
                                        </button>
                                    </form>
                                @else
                                    <span style="font-size: 12px; font-weight: 700; color: #15803D;">
                                        <i class="fa-solid fa-circle-check"></i> Converted
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 28px; color: #64748B;">
                                No leads found in this category.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add New Lead Modal (Using Existing modal classes) -->
    <div class="modal" id="addLeadModal">
        <div class="modal-dialog">
            <form action="{{ route('leads.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <span class="modal-title">Add New Lead</span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="client_name" class="form-control" placeholder="e.g. Rahul Sharma" required>
                    </div>

                    <div class="rk-grid-2" style="margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="rahul@gmail.com">
                        </div>
                        <div>
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" placeholder="9876543210" required>
                        </div>
                    </div>

                    <div class="rk-grid-2" style="margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Service / Project Type</label>
                            <select name="project_type" class="form-select" required>
                                <option value="Website Development">Website Development</option>
                                <option value="Digital Marketing">Digital Marketing</option>
                                <option value="AI/ML Development">AI/ML Development</option>
                                <option value="Mobile App Development">Mobile App Development</option>
                                <option value="SEO & Lead Generation">SEO & Lead Generation</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Initial Status</label>
                            <select name="status" class="form-select">
                                <option value="New Lead">New Lead</option>
                                <option value="Contacted">Contacted</option>
                                <option value="Interested">Interested</option>
                                <option value="Converted">Converted</option>
                                <option value="Lost">Lost</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Estimated Budget (₹)</label>
                        <input type="number" name="estimated_budget" class="form-control" placeholder="e.g. 45000">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-navy">Save Lead</button>
                </div>
            </form>
        </div>
    </div>
@endsection