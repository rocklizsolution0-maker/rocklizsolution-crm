<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Project;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $workspace = session('active_workspace', 'web_dev');

        $payments = Payment::with('project.client')
            ->whereHas('project', fn($q) => $q->where('workspace', $workspace))
            ->latest('paid_date')
            ->get();

        $projects = Project::with(['client', 'payments'])
            ->where('workspace', $workspace)
            ->latest()
            ->get();

        $totalCollected = Payment::where('status', 'Paid')
            ->whereHas('project', fn($q) => $q->where('workspace', $workspace))
            ->sum('total_amount');

        $totalGst = Payment::where('status', 'Paid')
            ->whereHas('project', fn($q) => $q->where('workspace', $workspace))
            ->sum('gst_amount');

        $totalBudget = Project::where('workspace', $workspace)->sum('budget');
        $totalPending = max(0, $totalBudget - $totalCollected);

        return view('admin.payments', compact(
            'payments',
            'projects',
            'totalCollected',
            'totalGst',
            'totalPending',
            'workspace'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'milestone_title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'gst_type' => 'required|in:inclusive,none',
            'payment_mode' => 'required|string|max:100',
            'status' => 'required|in:Paid,Pending',
            'paid_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        // Client ne jo exact paise diye hain, wahi final Total Amount rahega (upar se extra add nahi hoga)
        $totalAmount = (float) $request->amount;

        if ($request->gst_type === 'inclusive') {
            // Agar GST is amount mein included hai, to reverse breakup nikalega (Total same rahega)
            $baseAmount = round($totalAmount / 1.18, 2);
            $gstAmount = round($totalAmount - $baseAmount, 2);
        } else {
            $baseAmount = $totalAmount;
            $gstAmount = 0;
        }

        $nextNumber = (Payment::max('id') ?? 0) + 1;
        $invoiceNumber = 'INV-' . now()->format('Y') . '-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        Payment::create([
            'invoice_number' => $invoiceNumber,
            'project_id' => $request->project_id,
            'milestone_title' => $request->milestone_title,
            'amount' => $baseAmount,
            'gst_amount' => $gstAmount,
            'total_amount' => $totalAmount,
            'payment_mode' => $request->payment_mode,
            'status' => $request->status,
            'paid_date' => $request->paid_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('payments.index')->with('success', "Invoice {$invoiceNumber} of ₹" . number_format($totalAmount) . " recorded!");
    }

    public function markPaid(Payment $payment)
    {
        $payment->update([
            'status' => 'Paid',
            'paid_date' => now()->toDateString(),
        ]);

        return back()->with('success', "Invoice {$payment->invoice_number} marked as Paid!");
    }

    public function invoice(Payment $payment)
    {
        $payment->load('project.client');
        return view('admin.invoice_print', compact('payment'));
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return back()->with('success', 'Payment record deleted.');
    }
}