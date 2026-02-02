@extends('layouts.admin')

@section('admin-title', 'Visitor Analytics')

@section('admin-content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold"><i class="fas fa-chart-pie me-2 text-primary"></i>Visitor Analytics</h4>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
            <p class="text-muted mt-2">Data from {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to
                {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Visitor Sources -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Visitor Sources</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Source / Referer</th>
                                    <th class="text-end">Visits</th>
                                    <th class="text-end">%</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $totalVisits = $sources->sum('total'); @endphp
                                @forelse($sources as $source)
                                    <tr>
                                        <td>
                                            @if($source->domain == 'Direct / Unknown')
                                                <span class="badge bg-secondary-subtle text-secondary me-2">Direct</span>
                                            @else
                                                <span class="badge bg-info-subtle text-info me-2">Ref</span>
                                            @endif
                                            <span class="fw-semibold">{{ $source->domain }}</span>
                                            @if($source->referer)
                                                <div class="small text-muted text-truncate" style="max-width: 300px;">
                                                    <a href="{{ $source->referer }}" target="_blank"
                                                        class="text-decoration-none text-muted">
                                                        <i class="fas fa-external-link-alt small me-1"></i>{{ $source->referer }}
                                                    </a>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold">{{ number_format($source->total) }}</td>
                                        <td class="text-end small text-muted">
                                            {{ $totalVisits > 0 ? round(($source->total / $totalVisits) * 100, 1) : 0 }}%
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-muted">No data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Pages -->
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Top Pages</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Page URL</th>
                                    <th class="text-end">Visits</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topPages as $page)
                                    <tr>
                                        <td>
                                            <div class="text-truncate" style="max-width: 350px;">
                                                <a href="{{ $page->url }}" target="_blank"
                                                    class="text-decoration-none text-dark fw-semibold">
                                                    {{ $page->url }}
                                                </a>
                                            </div>
                                        </td>
                                        <td class="text-end fw-bold">
                                            <span class="badge bg-primary-subtle text-primary rounded-pill px-3">
                                                {{ number_format($page->visits) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">No data available</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection