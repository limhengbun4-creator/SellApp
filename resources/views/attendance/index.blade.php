@extends('layouts.app')

@section('title', 'Attendance')

@section('content')
    <!-- Attendance Status Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="app-card stat-card h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">Active</div>
                        <div class="stat-value text-success">{{ $stats['active'] }}</div>
                        <div class="small text-muted mt-1">{{ $stats['active_percent'] }}% of staff</div>
                    </div>
                    <div class="stat-icon" style="background: #dcfce7; color: #15803d;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="app-card stat-card h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">On Leave</div>
                        <div class="stat-value text-warning">{{ $stats['on_leave'] }}</div>
                        <div class="small text-muted mt-1">{{ $stats['on_leave_percent'] }}% of staff</div>
                    </div>
                    <div class="stat-icon" style="background: #fef3c7; color: #b45309;">
                        <i class="bi bi-calendar-minus-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="app-card stat-card h-100">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-medium mb-1">Inactive</div>
                        <div class="stat-value text-danger">{{ $stats['inactive'] }}</div>
                        <div class="small text-muted mt-1">{{ $stats['inactive_percent'] }}% of staff</div>
                    </div>
                    <div class="stat-icon" style="background: #fee2e2; color: #b91c1c;">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Staff Grouped by Status -->
    <div class="app-card p-3 p-md-4">
        <h3 class="h6 fw-bold mb-3">Staff Grouped by Attendance Status</h3>

        <ul class="nav nav-pills gap-2 mb-3" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="{{ route('attendance.index', ['tab' => 'on-leave']) }}"
                   class="nav-link {{ $activeTab === 'on-leave' ? 'active bg-warning text-dark' : 'bg-light text-dark' }}">
                    On Leave <span class="badge bg-white text-dark ms-1">{{ $stats['on_leave'] }}</span>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{ route('attendance.index', ['tab' => 'active']) }}"
                   class="nav-link {{ $activeTab === 'active' ? 'active bg-success' : 'bg-light text-dark' }}">
                    Active <span class="badge bg-white text-dark ms-1">{{ $stats['active'] }}</span>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="{{ route('attendance.index', ['tab' => 'inactive']) }}"
                   class="nav-link {{ $activeTab === 'inactive' ? 'active bg-danger' : 'bg-light text-dark' }}">
                    Inactive <span class="badge bg-white text-dark ms-1">{{ $stats['inactive'] }}</span>
                </a>
            </li>
        </ul>

        @if ($activeTab === 'active')
            @include('partials.staff-table', ['staff' => $activeStaff])
        @elseif ($activeTab === 'inactive')
            @include('partials.staff-table', ['staff' => $inactiveStaff])
        @else
            @include('partials.staff-table', ['staff' => $onLeaveStaff])
        @endif
    </div>
@endsection
