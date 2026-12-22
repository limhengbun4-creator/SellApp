@extends('layouts.app')

@section('title', 'Staff Directory')

@section('content')
    <div class="app-card p-3 p-md-4">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 mb-3">
            <div>
                <h3 class="h6 fw-bold mb-0">Full Staff Directory</h3>
                <small class="text-muted">Showing {{ $staff->total() }} of {{ $stats['total'] }} total employees</small>
            </div>
            <a href="{{ route('staff.create') }}" class="btn btn-purple btn-sm d-inline-flex align-items-center gap-1">
                <i class="bi bi-plus-lg"></i>
                <span>Add staff member</span>
            </a>
        </div>

        <!-- Search and Filter Form -->
        <form method="GET" action="{{ route('staff.index') }}" class="row g-2 mb-3">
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
                <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                @if ($search !== '' || $selectedDepartment !== '' || $selectedStatus !== '')
                    <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary" title="Clear filters">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>

        @include('partials.staff-table', ['staff' => $staff])
    </div>
@endsection
