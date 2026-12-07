@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/directory.css') }}">
@endpush

@section('content')
    <div class="rk-page-head">
        <div>
            <h2 class="rk-title">Clients Directory</h2>
            <p class="rk-subtitle">Click any client name to view their projects and payment ledger.</p>
        </div>
        <button type="button" class="btn-navy" data-bs-toggle="modal" data-bs-target="#addClientModal"><i
                class="fa-solid fa-plus"></i> Add Client</button>
    </div>

    <div class="crm-card p-0">
        <div class="table-responsive">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Contact</th>
                        <th>GSTIN</th>
                        <th>Projects</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td>
                                <a href="{{ route('clients.show', $client->id) }}" class="dir-name-link">{{ $client->name }}</a>
                                <div style="font-size: 11.5px; color: #64748B;">{{ $client->company_name ?? 'Individual' }}
                                </div>
                            </td>
                            <td>
                                <div>{{ $client->email }}</div><small
                                    style="color: #64748B;">{{ $client->phone ?? 'N/A' }}</small>
                            </td>
                            <td style="color: #64748B;">{{ $client->gst_number ?? 'Not Provided' }}</td>
                            <td><span class="badge bg-soft-blue">{{ $client->projects_count }} Linked</span></td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 6px;">
                                    <a href="{{ route('clients.show', $client->id) }}" class="rk-btn-outline">View Details</a>
                                    <form action="{{ route('clients.destroy', $client->id) }}" method="POST"
                                        onsubmit="return confirm('Delete client?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="rk-btn-danger"><i
                                                class="fa-regular fa-trash-can"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 28px; color: #64748B;">No clients added yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal" id="addClientModal">
        <div class="modal-dialog">
            <form action="{{ route('clients.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header"><span class="modal-title">Add New Client</span><button type="button"
                        class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div style="margin-bottom: 14px;"><label class="form-label">Client Name</label><input type="text"
                            name="name" class="form-control" required></div>
                    <div style="margin-bottom: 14px;"><label class="form-label">Company Name</label><input type="text"
                            name="company_name" class="form-control"></div>
                    <div class="rk-grid-2" style="margin-bottom: 14px;">
                        <div><label class="form-label">Email</label><input type="email" name="email" class="form-control"
                                required></div>
                        <div><label class="form-label">Phone</label><input type="text" name="phone" class="form-control">
                        </div>
                    </div>
                    <div><label class="form-label">GST Number</label><input type="text" name="gst_number"
                            class="form-control"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn-navy">Save Client</button>
                </div>
            </form>
        </div>
    </div>
@endsection