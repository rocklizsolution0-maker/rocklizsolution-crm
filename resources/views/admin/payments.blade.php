@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/billing.css') }}">
@endpush

@php
    $totalCollected = $payments->where('status', 'Paid')->sum('total_amount');
    $totalBudgetAll = $projects->sum('budget');
    $pendingBalance = max(0, $totalBudgetAll - $totalCollected);
    $includedGst = $payments->where('status', 'Paid')->sum(function ($p) {
        return max(0, $p->total_amount - $p->amount);
    });
@endphp

@section('content')
    <div class="rk-page-head">
        <div>
            <h2 class="rk-title">Billing, Milestones & Invoices</h2>
            <p class="rk-subtitle">Record exact client payments received, track pending balances, and generate invoices.</p>
        </div>
        <button type="button" class="btn-navy" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
            <i class="fa-solid fa-plus"></i> Record Payment / Invoice
        </button>
    </div>

    <!-- 3 Horizontal Financial KPI Cards (Pure Custom CSS Grid) -->
    <div class="bill-kpi-grid">
        <div class="bill-kpi-card kpi-collected">
            <div class="bill-kpi-top">
                <span class="bill-kpi-label">Total Collected Payment</span>
                <div class="bill-kpi-icon bill-icon-green">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </div>
            </div>
            <div class="bill-kpi-amount" style="color: #15803D;">₹{{ number_format($totalCollected) }}</div>
            <div class="bill-kpi-sub">Exact amount received from clients</div>
        </div>

        <div class="bill-kpi-card kpi-pending">
            <div class="bill-kpi-top">
                <span class="bill-kpi-label">Pending Client Balance</span>
                <div class="bill-kpi-icon bill-icon-amber">
                    <i class="fa-regular fa-clock"></i>
                </div>
            </div>
            <div class="bill-kpi-amount" style="color: #B45309;">₹{{ number_format($pendingBalance) }}</div>
            <div class="bill-kpi-sub">Remaining balance across projects</div>
        </div>

        <div class="bill-kpi-card kpi-gst">
            <div class="bill-kpi-top">
                <span class="bill-kpi-label">Included GST Component</span>
                <div class="bill-kpi-icon bill-icon-blue">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
            <div class="bill-kpi-amount" style="color: #1D4ED8;">₹{{ number_format($includedGst) }}</div>
            <div class="bill-kpi-sub">GST included inside received payments</div>
        </div>
    </div>

    <!-- Project Budget vs Received Payment Breakdown -->
    <div class="crm-card" style="margin-bottom: 24px;">
        <div class="bill-section-title">Project Budget vs. Received Payment</div>
        <div class="bill-section-sub">Track project-wise collection progress and pending dues.</div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Project / Campaign</th>
                        <th>Client</th>
                        <th>Total Budget</th>
                        <th>Received</th>
                        <th>Pending</th>
                        <th>Progress</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $proj)
                        @php
                            $projPaid = $proj->paid_amount;
                            $projPend = $proj->pending_amount;
                            $projPct = $proj->budget > 0 ? min(100, round(($projPaid / $proj->budget) * 100)) : 0;
                        @endphp
                        <tr>
                            <td>
                                <a href="{{ route('projects.show', $proj->id) }}" style="font-weight: 700; color: #1D4ED8;">
                                    {{ $proj->title }}
                                </a>
                            </td>
                            <td style="font-weight: 600;">{{ $proj->client->name ?? 'N/A' }}</td>
                            <td style="font-weight: 700; color: #0F294A;">₹{{ number_format($proj->budget) }}</td>
                            <td style="font-weight: 700; color: #15803D;">₹{{ number_format($projPaid) }}</td>
                            <td style="font-weight: 700; color: #DC2626;">₹{{ number_format($projPend) }}</td>
                            <td style="white-space: nowrap;">
                                <div class="bill-prog-wrap">
                                    <div class="bill-prog-fill" style="width: {{ $projPct }}%;"></div>
                                </div>
                                <span style="font-size: 11.5px; font-weight: 700; color: #0F294A;">{{ $projPct }}%</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 22px; color: #64748B;">No projects found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Invoices & Payment Ledger Table -->
    <div class="crm-card p-0">
        <div style="padding: 18px 20px 0 20px;">
            <div class="bill-section-title">Invoices & Payment Ledger</div>
            <div class="bill-section-sub">All recorded milestone payments and generated tax invoices.</div>
        </div>

        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Project / Campaign & Client</th>
                        <th>Milestone</th>
                        <th>Total Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $pay)
                        <tr>
                            <td style="font-weight: 800; color: #1D4ED8;">{{ $pay->invoice_number }}</td>
                            <td>
                                <div style="font-weight: 700; color: #0F294A;">{{ $pay->project->title ?? 'N/A' }}</div>
                                <div style="font-size: 11.5px; color: #64748B;">{{ $pay->project->client->name ?? '' }}</div>
                            </td>
                            <td style="font-size: 12.5px;">{{ $pay->milestone_title }}</td>
                            <td style="font-weight: 800; color: #0F294A;">₹{{ number_format($pay->total_amount) }}</td>
                            <td style="font-size: 12px; color: #64748B;">
                                {{ $pay->paid_date ? \Carbon\Carbon::parse($pay->paid_date)->format('d M Y') : 'Pending' }}
                            </td>
                            <td>
                                <span class="badge {{ $pay->status === 'Paid' ? 'bg-soft-green' : 'bg-soft-amber' }}">
                                    {{ $pay->status }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; align-items: center; gap: 6px;">
                                    <a href="{{ route('payments.invoice', $pay->id) }}" class="rk-btn-outline"
                                        title="View Invoice">
                                        <i class="fa-solid fa-file-invoice"></i> Invoice
                                    </a>

                                    @if($pay->status !== 'Paid')
                                        <form action="{{ route('payments.markPaid', $pay->id) }}" method="POST"
                                            style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn-navy" style="padding: 6px 11px; font-size: 12px;">
                                                Mark Paid
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('payments.destroy', $pay->id) }}" method="POST"
                                        style="display: inline;" onsubmit="return confirm('Delete this invoice?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rk-btn-danger">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 28px; color: #64748B;">
                                No payment records found yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Record Payment / Invoice Modal -->
    <div class="modal" id="addPaymentModal">
        <div class="modal-dialog">
            <form action="{{ route('payments.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <span class="modal-title">Record Client Payment / Invoice</span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Select Project / Campaign</label>
                        <select name="project_id" class="form-select" required>
                            @foreach($projects as $proj)
                                <option value="{{ $proj->id }}">{{ $proj->title }} ({{ $proj->client->name ?? 'Client' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Milestone Title</label>
                        <input type="text" name="milestone_title" class="form-control"
                            placeholder="e.g. 50% Advance / Final Delivery" required>
                    </div>

                    <div class="rk-grid-2" style="margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Amount (₹)</label>
                            <input type="number" step="0.01" min="1" name="amount" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">GST Type</label>
                            <select name="gst_type" class="form-select" required>
                                <option value="inclusive">Inclusive of GST (18%)</option>
                                <option value="exclusive">Exclusive of GST (+18%)</option>
                                <option value="none">No GST (0%)</option>
                            </select>
                        </div>
                    </div>

                    <div class="rk-grid-2" style="margin-bottom: 14px;">
                        <div>
                            <label class="form-label">GST % (Optional)</label>
                            <input type="number" step="0.01" min="0" name="gst_rate" value="18" class="form-control">
                        </div>
                        <div>
                            <label class="form-label">Payment Mode</label>
                            <select name="payment_mode" class="form-select" required>
                                <option value="UPI">UPI</option>
                                <option value="Bank Transfer">Bank Transfer (NEFT/IMPS)</option>
                                <option value="Razorpay">Razorpay / Online</option>
                                <option value="Cash">Cash</option>
                                <option value="Cheque">Cheque</option>
                            </select>
                        </div>
                    </div>

                    <div class="rk-grid-2">
                        <div>
                            <label class="form-label">Payment Status</label>
                            <select name="status" class="form-select">
                                <option value="Paid">Paid (Received)</option>
                                <option value="Pending">Pending (Unpaid Invoice)</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Payment Date</label>
                            <input type="date" name="paid_date" value="{{ now()->toDateString() }}" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-navy">Save Invoice</button>
                </div>
            </form>
        </div>
    </div>
@endsection