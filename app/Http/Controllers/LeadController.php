<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $selectedStatus = $request->input('status', 'All');

        $totalLeadsCount = Lead::count();
        $newLeadsCount = Lead::whereIn('status', ['New', 'New Lead'])->count();
        $contactedLeadsCount = Lead::where('status', 'Contacted')->count();
        $interestedLeadsCount = Lead::where('status', 'Interested')->count();
        $convertedLeadsCount = Lead::where('status', 'Converted')->count();
        $lostLeadsCount = Lead::where('status', 'Lost')->count();

        $query = Lead::latest();

        if ($selectedStatus !== 'All') {
            if ($selectedStatus === 'New Lead') {
                $query->whereIn('status', ['New', 'New Lead']);
            } else {
                $query->where('status', $selectedStatus);
            }
        }

        $leads = $query->get();

        return view('admin.leads', compact(
            'leads',
            'selectedStatus',
            'totalLeadsCount',
            'newLeadsCount',
            'contactedLeadsCount',
            'interestedLeadsCount',
            'convertedLeadsCount',
            'lostLeadsCount'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:30',
            'project_type' => 'required|string|max:120',
            'estimated_budget' => 'nullable|numeric|min:0',
            'status' => 'nullable|string',
            'source' => 'nullable|string|max:100',
        ]);

        Lead::create([
            'client_name' => $request->client_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'project_type' => $request->project_type,
            'estimated_budget' => $request->estimated_budget ?? 0,
            'status' => $request->status ?? 'New Lead',
            'source' => $request->source ?? 'Direct Inquiry',
        ]);

        return redirect()->route('leads.index')->with('success', 'New lead added successfully!');
    }

    public function updateStatus(Request $request, Lead $lead)
    {
        $request->validate([
            'status' => 'required|in:New Lead,Contacted,Interested,Converted,Lost',
        ]);

        $lead->update(['status' => $request->status]);

        return back()->with('success', "Lead status updated to {$request->status}!");
    }

    public function convertToProject(Lead $lead)
    {
        $client = Client::firstOrCreate(
            ['email' => $lead->email ?: strtolower(str_replace(' ', '', $lead->client_name)) . '@client.com'],
            [
                'name' => $lead->client_name,
                'phone' => $lead->phone,
                'status' => 'Active',
            ]
        );

        $workspace = str_contains(strtolower($lead->project_type), 'marketing')
            ? 'digital_marketing'
            : 'web_dev';

        Project::create([
            'title' => $lead->client_name . ' - ' . $lead->project_type,
            'client_id' => $client->id,
            'workspace' => $workspace,
            'stage' => $workspace === 'digital_marketing' ? 'Strategy & Audit' : 'UI/UX Design',
            'status' => 'Active',
            'budget' => $lead->estimated_budget ?? 0,
        ]);

        $lead->update(['status' => 'Converted']);

        return redirect()->route('projects.index')->with('success', 'Lead converted into an active Project & Client!');
    }
}