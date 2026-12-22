<section class="welcome-banner">
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 position-relative" style="z-index: 1;">
        <div>
            <h2 class="h4 fw-bold mb-1">{{ $greeting['message'] }}, Admin !</h2>
            <p class="mb-0 opacity-75 small">
                <i class="bi bi-clock me-1"></i>{{ $greeting['date'] }} &bull; {{ $greeting['time'] }} (Asia/Phnom_Penh)
            </p>
        </div>

        <a href="{{ route('staff.create') }}" class="btn btn-banner d-inline-flex align-items-center gap-2">
            <i class="bi bi-plus-circle-fill"></i>
            <span>Add new staff</span>
        </a>
    </div>
</section>
