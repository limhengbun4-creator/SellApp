@extends('layouts.app')

@section('title', $member['name'] . ' - Staff Details')

@section('content')
    @php
        $statusClass = match ($member['status']) {
            'Active' => 'status-active',
            'On Leave' => 'status-on-leave',
            default => 'status-inactive',
        };
    @endphp

    <div class="app-card p-3 p-md-4">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 pb-4 border-bottom">
            <div class="d-flex align-items-center gap-3">
                <span class="avatar-circle avatar-lg" style="background-color: {{ $member['avatar_color'] }};">
                    {{ \App\Data\StaffData::initials($member['name']) }}
                </span>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h3 class="h5 fw-bold mb-0">{{ $member['name'] }}</h3>
                        <span class="status-badge {{ $statusClass }}">{{ $member['status'] }}</span>
                    </div>
                    <div class="text-muted">{{ $member['position'] }} &bull; {{ $member['department'] }}</div>
                    <div class="small mt-1">
                        <span class="badge bg-light text-dark border">{{ $member['staff_id'] }}</span>
                        @if (! empty($member['is_custom']))
                            <span class="badge bg-primary-subtle text-primary ms-1">Added in Session</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('staff.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Back
                </a>
                <a href="{{ route('staff.edit', $member['id']) }}" class="btn btn-purple btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit
                </a>
                <form action="{{ route('staff.destroy', $member['id']) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete {{ addslashes($member['name']) }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash me-1"></i>Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="row g-3 pt-4">
            <div class="col-12 col-md-6">
                <div class="p-3 bg-light rounded-3 h-100">
                    <div class="text-muted small mb-1"><i class="bi bi-envelope me-1"></i>Email Address</div>
                    <div class="fw-semibold">{{ $member['email'] }}</div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="p-3 bg-light rounded-3 h-100">
                    <div class="text-muted small mb-1"><i class="bi bi-telephone me-1"></i>Phone Number</div>
                    <div class="fw-semibold">{{ $member['phone'] }}</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="p-3 bg-light rounded-3 h-100">
                    <div class="text-muted small mb-1"><i class="bi bi-building me-1"></i>Department</div>
                    <div class="fw-semibold">{{ $member['department'] }}</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="p-3 bg-light rounded-3 h-100">
                    <div class="text-muted small mb-1"><i class="bi bi-briefcase me-1"></i>Position</div>
                    <div class="fw-semibold">{{ $member['position'] }}</div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="p-3 bg-light rounded-3 h-100">
                    <div class="text-muted small mb-1"><i class="bi bi-calendar-event me-1"></i>Join Date</div>
                    <div class="fw-semibold">{{ \Carbon\Carbon::parse($member['join_date'])->format('F d, Y') }}</div>
                </div>
            </div>
            <div class="col-12">
                <div class="p-3 bg-light rounded-3">
                    <div class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>Address</div>
                    <div class="fw-semibold">{{ $member['address'] }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
