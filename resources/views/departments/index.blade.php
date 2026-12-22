@extends('layouts.app')

@section('title', 'Departments')

@section('content')
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 mb-3">
        <div>
            <h3 class="h6 fw-bold mb-0">All Departments ({{ count($departments) }})</h3>
            <small class="text-muted">Total of {{ $stats['total'] }} employees across {{ $stats['departments'] }} departments</small>
        </div>
        <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-bar-chart-line me-1"></i>View Department Report
        </a>
    </div>

    <div class="row g-3">
        @foreach ($departments as $dept)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="app-card stat-card h-100 d-flex flex-column">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="dept-icon" style="background-color: {{ $dept['color'] }};">
                                <i class="bi {{ $dept['icon'] }}"></i>
                            </div>
                            <div>
                                <h4 class="h6 fw-bold mb-0">{{ $dept['name'] }}</h4>
                                <small class="text-muted">{{ $dept['percent'] }}% of workforce</small>
                            </div>
                        </div>
                        <span class="badge rounded-pill bg-light text-dark border fs-6 px-3 py-2">
                            {{ $dept['total'] }}
                        </span>
                    </div>

                    <p class="text-muted small mb-3 flex-grow-1">{{ $dept['description'] }}</p>

                    <div class="progress mb-3">
                        <div class="progress-bar" role="progressbar"
                             style="width: {{ $dept['percent'] }}%; background-color: {{ $dept['color'] }};"
                             aria-valuenow="{{ $dept['percent'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between small pt-2 border-top">
                        <div class="d-flex gap-2">
                            <span class="text-success fw-semibold">{{ $dept['active'] }} Active</span>
                            <span class="text-muted">&bull;</span>
                            <span class="text-warning fw-semibold">{{ $dept['on_leave'] }} Leave</span>
                        </div>
                        <a href="{{ route('staff.index', ['department' => $dept['name']]) }}" class="text-decoration-none fw-semibold">
                            View staff <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
