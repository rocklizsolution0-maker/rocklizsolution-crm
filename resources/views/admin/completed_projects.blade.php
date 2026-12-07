@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/projects.css') }}">
@endpush

@php $isMarketing = ($workspace ?? session('active_workspace', 'web_dev')) === 'digital_marketing'; @endphp

@section('content')
    <div class="rk-page-head">
        <div>
            <h2 class="rk-title">{{ $isMarketing ? 'Completed Digital Marketing Campaigns' : 'Completed & Live Web Projects' }}</h2>
            <p class="rk-subtitle">Delivered client work with live URLs, reports, and summary.</p>
        </div>
        @if($activeProjects->count() > 0)
            <button type="button" class="btn-navy" data-bs-toggle="modal" data-bs-target="#markCompletedModal">
                <i class="fa-solid fa-circle-check"></i> Mark Completed & Add Live Link
            </button>
        @endif
    </div>

    <div class="rk-grid-3">
        @forelse($completedProjects as $project)
            <div class="portfolio-card">
                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <span class="badge bg-soft-blue">Delivered</span>
                        <small style="font-size: 11px; color: #64748B;">{{ $project->completed_at ? $project->completed_at->format('d M Y') : $project->updated_at->format('d M Y') }}</small>
                    </div>
                    <h4 style="font-size: 16px; font-weight: 800; color: #0F294A; margin-bottom: 4px;">{{ $project->title }}</h4>
                    <div style="font-size: 12.5px; color: #64748B; margin-bottom: 8px;">Client: <strong style="color: #0F294A;">{{ $project->client->name ?? 'Client' }}</strong></div>
                    @if($project->tech_or_channels)
                        <div>@foreach(explode(',', $project->tech_or_channels) as $tag)<span class="badge bg-soft-blue" style="margin: 2px;">{{ trim($tag) }}</span>@endforeach</div>
                    @endif
                    <div class="portfolio-summary-box">{{ $project->delivery_summary ?? 'No delivery summary added yet.' }}</div>
                </div>
                <div class="portfolio-footer">
                    @if($project->live_url)
                        <a href="{{ $project->live_url }}" target="_blank" class="btn-navy" style="padding: 6px 12px; font-size: 12px;">Visit Live Link ↗</a>
                    @else
                        <button type="button" class="rk-btn-outline" data-bs-toggle="modal" data-bs-target="#editPortfolioModal{{ $project->id }}">+ Add Live Link</button>
                    @endif
                    <button type="button" class="rk-btn-light" data-bs-toggle="modal" data-bs-target="#editPortfolioModal{{ $project->id }}">Edit Details</button>
                </div>
            </div>
        @empty
            <div class="crm-card" style="grid-column: 1 / -1; text-align: center; padding: 36px;">
                <h4 style="color: #0F294A;">No Completed {{ $isMarketing ? 'Campaigns' : 'Projects' }} Yet</h4>
            </div>
        @endforelse
    </div>

    @foreach($completedProjects as $project)
        <div class="modal" id="editPortfolioModal{{ $project->id }}">
            <div class="modal-dialog">
                <form action="{{ route('projects.updatePortfolio', $project->id) }}" method="POST" class="modal-content">
                    @csrf @method('PATCH')
                    <div class="modal-header"><span class="modal-title">{{ $project->title }}</span><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <div style="margin-bottom: 14px;"><label class="form-label">Live URL</label><input type="url" name="live_url" value="{{ $project->live_url }}" class="form-control"></div>
                        <div style="margin-bottom: 14px;"><label class="form-label">Report / Repo URL</label><input type="url" name="repo_or_report_url" value="{{ $project->repo_or_report_url }}" class="form-control"></div>
                        <div style="margin-bottom: 14px;"><label class="form-label">Tech Stack / Channels</label><input type="text" name="tech_or_channels" value="{{ $project->tech_or_channels }}" class="form-control"></div>
                        <div><label class="form-label">Delivery Summary</label><textarea name="delivery_summary" class="form-control" rows="3">{{ $project->delivery_summary }}</textarea></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-navy">Save Details</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach

    @if($activeProjects->count() > 0)
        <div class="modal" id="markCompletedModal">
            <div class="modal-dialog">
                <form id="quickCompleteForm" method="POST" class="modal-content">
                    @csrf @method('PATCH')
                    <div class="modal-header"><span class="modal-title">Complete & Add Live Link</span><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body">
                        <div style="margin-bottom: 14px;">
                            <label class="form-label">Select {{ $isMarketing ? 'Campaign' : 'Project' }}</label>
                            <select id="quickProjectSelect" class="form-select">
                                @foreach($activeProjects as $ap)<option value="{{ route('projects.updatePortfolio', $ap->id) }}">{{ $ap->title }}</option>@endforeach
                            </select>
                        </div>
                        <div style="margin-bottom: 14px;"><label class="form-label">Live URL</label><input type="url" name="live_url" class="form-control" required></div>
                        <div><label class="form-label">Summary</label><textarea name="delivery_summary" class="form-control" rows="3"></textarea></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="rk-btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn-navy">Publish</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', () => {
            const s = document.getElementById('quickProjectSelect'), f = document.getElementById('quickCompleteForm');
            if (s && f) { f.action = s.value; s.addEventListener('change', () => f.action = s.value); }
        });
        </script>
    @endif
@endsection