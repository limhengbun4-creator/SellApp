@extends('layouts.app')

@section('title', 'Edit Staff Member')

@section('content')
    <div class="app-card p-3 p-md-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h3 class="h6 fw-bold mb-0">Edit Staff Member</h3>
                <small class="text-muted">{{ $member['name'] }} ({{ $member['staff_id'] }})</small>
            </div>
            <a href="{{ route('staff.show', $member['id']) }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to Profile
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 border-0">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i>Please fix the errors below:</div>
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('staff.update', $member['id']) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('staff._form', ['member' => $member])

            <div class="d-flex gap-2 mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-purple">
                    <i class="bi bi-check-lg me-1"></i>Update Staff Member
                </button>
                <a href="{{ route('staff.show', $member['id']) }}" class="btn btn-light border">Cancel</a>
            </div>
        </form>
    </div>
@endsection
