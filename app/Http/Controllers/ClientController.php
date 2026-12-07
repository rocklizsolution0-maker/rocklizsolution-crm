<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Payment;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::withCount('projects')->latest()->get();
        return view('admin.clients', compact('clients'));
    }

    public function show(Client $client)
    {
        $client->load(['projects.assignee', 'projects.payments']);

        $projectIds = $client->projects->pluck('id');
        $payments = Payment::with('project')->whereIn('project_id', $projectIds)->latest('paid_date')->get();
        $totalBudget = $client->projects->sum('budget');
        $totalCollected = $payments->where('status', 'Paid')->sum('total_amount');
        $totalPending = max(0, $totalBudget - $totalCollected);

        return view('admin.client_show', compact(
            'client',
            'payments',
            'totalBudget',
            'totalCollected',
            'totalPending'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'phone' => 'nullable|string|max:20',
            'gst_number' => 'nullable|string|max:50',
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index')->with('success', 'Client added successfully!');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return back()->with('success', 'Client removed.');
    }
}