<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>{{ $payment->invoice_number }} - Rockliz Solution Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #F8FAFC;
            font-family: 'Inter', sans-serif;
        }

        .invoice-box {
            max-width: 800px;
            margin: 30px auto;
            background: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        @media print {
            body {
                background: #fff;
            }

            .invoice-box {
                box-shadow: none;
                margin: 0;
                padding: 20px;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-outline-secondary">← Back to Billing</a>
            <button onclick="window.print()" class="btn btn-sm btn-primary">Print / Save as PDF</button>
        </div>

        <div class="d-flex justify-content-between border-bottom pb-4 mb-4">
            <div>
                <h3 class="fw-bold mb-1" style="color: #162B4D;">ROCKLIZ SOLUTION DIGITAL</h3>
                <p class="text-muted small mb-0">Web Development & Digital Marketing Agency<br>GSTIN: 09AABCR1234F1Z5 •
                    contact@rockliz.com</p>
            </div>
            <div class="text-end">
                <h4 class="fw-bold text-uppercase text-muted mb-1">TAX INVOICE</h4>
                <div class="fw-bold text-dark">{{ $payment->invoice_number }}</div>
                <small class="text-muted">Date: {{ $payment->paid_date->format('d M Y') }}</small><br>
                <span
                    class="badge {{ $payment->status === 'Paid' ? 'bg-success' : 'bg-warning text-dark' }} mt-1">{{ strtoupper($payment->status) }}</span>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-6">
                <small class="text-uppercase text-muted fw-bold">Billed To:</small>
                <h6 class="fw-bold mt-1 mb-0">{{ $payment->project->client->name ?? 'Client' }}</h6>
                <p class="text-muted small mb-0">
                    {{ $payment->project->client->company_name ?? '' }}<br>
                    {{ $payment->project->client->email ?? '' }}<br>
                    {{ $payment->project->client->phone ?? '' }}<br>
                    @if(!empty($payment->project->client->gst_number))
                        GSTIN: {{ $payment->project->client->gst_number }}
                    @endif
                </p>
            </div>
            <div class="col-6 text-end">
                <small class="text-uppercase text-muted fw-bold">Project Details:</small>
                <h6 class="fw-bold mt-1 mb-0">{{ $payment->project->title }}</h6>
                <small class="text-muted">Payment Mode: {{ $payment->payment_mode }}</small>
            </div>
        </div>

        <table class="table table-bordered mb-4">
            <thead class="table-light">
                <tr>
                    <th>Description / Milestone</th>
                    <th class="text-end" style="width: 180px;">Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>{{ $payment->milestone_title }}</strong><br>
                        <small class="text-muted">Project: {{ $payment->project->title }}</small>
                    </td>
                    <td class="text-end">₹{{ number_format($payment->amount, 2) }}</td>
                </tr>
                @if($payment->gst_amount > 0)
                    <tr>
                        <td class="text-end text-muted">GST (18%)</td>
                        <td class="text-end">₹{{ number_format($payment->gst_amount, 2) }}</td>
                    </tr>
                @endif
                <tr class="table-light">
                    <td class="text-end fw-bold">Total Payable</td>
                    <td class="text-end fw-bold fs-5" style="color: #162B4D;">
                        ₹{{ number_format($payment->total_amount, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="text-center text-muted small pt-3 border-top">
            Thank you for your business with Rockliz Solution Digital!
        </div>
    </div>
</body>

</html>