@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Four Summary Cards (all calculated dynamically) -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="app-card stat-card h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">Total staff</div>
                        <div class="stat-value">{{ $stats['total'] }}</div>
                        <div class="small text-muted mt-1">All employees</div>
                    </div>
                    <div class="stat-icon" style="background: #ede9fe; color: #6d28d9;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="app-card stat-card h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">Active staff</div>
                        <div class="stat-value text-success">{{ $stats['active'] }}</div>
                        <div class="small text-muted mt-1">{{ $stats['active_percent'] }}% of workforce</div>
                    </div>
                    <div class="stat-icon" style="background: #dcfce7; color: #15803d;">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="app-card stat-card h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">Departments</div>
                        <div class="stat-value" style="color: #0284c7;">{{ $stats['departments'] }}</div>
                        <div class="small text-muted mt-1">Active teams</div>
                    </div>
                    <div class="stat-icon" style="background: #e0f2fe; color: #0284c7;">
                        <i class="bi bi-building-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="app-card stat-card h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">On leave</div>
                        <div class="stat-value text-warning">{{ $stats['on_leave'] }}</div>
                        <div class="small text-muted mt-1">{{ $stats['on_leave_percent'] }}% of workforce</div>
                    </div>
                    <div class="stat-icon" style="background: #fef3c7; color: #b45309;">
                        <i class="bi bi-calendar-minus-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Staff Directory Card -->
        <div class="col-12 col-xxl-9">
            <div class="app-card p-3 p-md-4 h-100">
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 mb-3">
                    <div>
                        <h3 class="h6 fw-bold mb-0">Staff directory</h3>
                        <small class="text-muted">Search, filter, and manage employees</small>
                    </div>
                    <a href="{{ route('staff.create') }}" class="btn btn-purple btn-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-plus-lg"></i>
                        <span>Add staff member</span>
                    </a>
                </div>

                <!-- Search and Filter Form -->
                <form method="GET" action="{{ route('dashboard') }}" class="row g-2 mb-3">
                    <div class="col-12 col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" name="search" value="{{ $search }}"
                                   class="form-control border-start-0"
                                   placeholder="Search by name, email or staff ID...">
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <select name="department" class="form-select">
                            <option value="">All departments</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept }}" @selected($selectedDepartment === $dept)>{{ $dept }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6 col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All statuses</option>
                            @foreach ($statuses as $statusOption)
                                <option value="{{ $statusOption }}" @selected($selectedStatus === $statusOption)>{{ $statusOption }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-2 d-flex gap-1">
                        <button type="submit" class="btn btn-primary grow">Filter</button>
                        @if ($search !== '' || $selectedDepartment !== '' || $selectedStatus !== '')
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary" title="Clear filters">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Reusable Staff Table (10 per page) -->
                @include('partials.staff-table', ['staff' => $staff])
            </div>
        </div>

        <!-- Attendance Summary Card -->
        <div class="col-12 col-xxl-3">
            <div class="app-card p-3 p-md-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h3 class="h6 fw-bold mb-0">Attendance summary</h3>
                    <a href="{{ route('attendance.index') }}" class="small text-decoration-none">View all</a>
                </div>

                <!-- Active -->
                <div class="mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small fw-semibold text-dark">
                            <i class="bi bi-circle-fill text-success me-1" style="font-size: 0.55rem;"></i>Active
                        </span>
                        <span class="small fw-bold">{{ $stats['active'] }} <span class="text-muted fw-normal">({{ $stats['active_percent'] }}%)</span></span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-success" role="progressbar"
                             style="width: {{ $stats['active_percent'] }}%;"
                             aria-valuenow="{{ $stats['active_percent'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <!-- On Leave -->
                <div class="mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small fw-semibold text-dark">
                            <i class="bi bi-circle-fill text-warning me-1" style="font-size: 0.55rem;"></i>On leave
                        </span>
                        <span class="small fw-bold">{{ $stats['on_leave'] }} <span class="text-muted fw-normal">({{ $stats['on_leave_percent'] }}%)</span></span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-warning" role="progressbar"
                             style="width: {{ $stats['on_leave_percent'] }}%;"
                             aria-valuenow="{{ $stats['on_leave_percent'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <!-- Inactive -->
                <div class="mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small fw-semibold text-dark">
                            <i class="bi bi-circle-fill text-danger me-1" style="font-size: 0.55rem;"></i>Inactive
                        </span>
                        <span class="small fw-bold">{{ $stats['inactive'] }} <span class="text-muted fw-normal">({{ $stats['inactive_percent'] }}%)</span></span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar bg-danger" role="progressbar"
                             style="width: {{ $stats['inactive_percent'] }}%;"
                             aria-valuenow="{{ $stats['inactive_percent'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <hr>

                <div class="d-flex align-items-center justify-content-between small">
                    <span class="text-muted">Total recorded staff</span>
                    <span class="fw-bold text-dark">{{ $stats['total'] }}</span>
                </div>

                <div class="d-grid gap-2 mt-3">
                    <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-bar-chart-line me-1"></i>Open Reports
                    </a>
                    <a href="{{ route('departments.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-building me-1"></i>Browse Departments
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
