@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/billing.css') }}">
@endpush

@section('content')
    <div class="detail-back-bar no-print">
        <a href="{{ route('payments.index') }}" class="rk-btn-light">
            <i class="fa-solid fa-arrow-left"></i> Back to Billing
        </a>
        <button type="button" onclick="window.print()" class="btn-navy">
            <i class="fa-solid fa-print"></i> Print / Save PDF Invoice
        </button>
    </div>

    <div class="invoice-sheet">
        <!-- Top Header -->
        <div class="invoice-banner">
            <div>
                <h2 class="invoice-brand-title">ROCKLIZ SOLUTION DIGITAL</h2>
                <p class="invoice-brand-sub">Web Development & Digital Marketing Agency</p>
            </div>
            <div class="invoice-meta-right">
                <span class="badge bg-soft-blue" style="font-size: 12px;">TAX INVOICE</span>
                <div class="invoice-num">{{ $payment->invoice_number }}</div>
                <div class="invoice-date">
                    Date:
                    {{ $payment->paid_date ? \Carbon\Carbon::parse($payment->paid_date)->format('d M Y') : now()->format('d M Y') }}
                </div>
            </div>
        </div>

        <!-- Client & Project Details -->
        <div class="invoice-parties">
            <div>
                <div class="invoice-party-label">Billed To</div>
                <div class="invoice-client-name">{{ $payment->project->client->name ?? 'Client' }}</div>
                @if(!empty($payment->project->client->company_name))
                    <div class="invoice-party-text">{{ $payment->project->client->company_name }}</div>
                @endif
                <div class="invoice-party-text">{{ $payment->project->client->email ?? '' }}</div>
                @if(!empty($payment->project->client->phone))
                    <div class="invoice-party-text">{{ $payment->project->client->phone }}</div>
                @endif
                @if(!empty($payment->project->client->gst_number))
                    <div class="invoice-gst-tag">GSTIN: {{ $payment->project->client->gst_number }}</div>
                @endif
            </div>

            <div style="text-align: right;">
                <div class="invoice-party-label">Project / Campaign</div>
                <div class="invoice-client-name" style="font-size: 15px;">
                    {{ $payment->project->title ?? 'Agency Service' }}
                </div>
                <div style="margin-top: 8px;">
                    <span class="badge {{ $payment->status === 'Paid' ? 'bg-soft-green' : 'bg-soft-amber' }}">
                        Payment Status: {{ $payment->status }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Milestone Line Item Table -->
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Description / Milestone</th>
                        <th style="text-align: right;">Base Amount</th>
                        <th style="text-align: right;">GST ({{ $payment->gst_rate ?? 0 }}%)</th>
                        <th style="text-align: right;">Total Payable</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="font-weight: 600; color: #0F294A;">{{ $payment->milestone_title }}</td>
                        <td style="text-align: right;">₹{{ number_format($payment->amount, 2) }}</td>
                        <td style="text-align: right;">₹{{ number_format($payment->total_amount - $payment->amount, 2) }}
                        </td>
                        <td style="text-align: right; font-weight: 800; color: #1D4ED8;">
                            ₹{{ number_format($payment->total_amount, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Grand Total Box -->
        <div class="invoice-summary-box">
            <div class="invoice-totals">
                <div class="invoice-total-row">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($payment->amount, 2) }}</span>
                </div>
                <div class="invoice-total-row">
                    <span>GST ({{ $payment->gst_rate ?? 0 }}%)</span>
                    <span>₹{{ number_format($payment->total_amount - $payment->amount, 2) }}</span>
                </div>
                <div class="invoice-total-grand">
                    <span>Grand Total</span>
                    <span>₹{{ number_format($payment->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="invoice-footer-note">
            Thank you for partnering with Rockliz Solution Digital. This is a computer-generated invoice.
        </div>
    </div>
@endsection