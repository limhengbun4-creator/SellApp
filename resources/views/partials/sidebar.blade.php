<!-- Brand Title -->
<a href="{{ route('dashboard') }}" class="sidebar-brand">
    <div class="brand-icon">
        <i class="bi bi-people-fill"></i>
    </div>
    <div class="brand-text">
        Staff Management<br>System
    </div>
    @if (! empty($isMobile))
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    @endif
</a>

<!-- Navigation Links -->
<nav class="sidebar-nav">
    <div class="text-uppercase text-muted fw-semibold small px-2 mb-2" style="font-size: 0.7rem; letter-spacing: 0.06em;">
        Main Menu
    </div>

    <a href="{{ route('dashboard') }}"
       class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('staff.index') }}"
       class="sidebar-link {{ request()->routeIs('staff.*') ? 'active' : '' }}">
        <i class="bi bi-person-lines-fill"></i>
        <span>Staff Directory</span>
    </a>

    <a href="{{ route('departments.index') }}"
       class="sidebar-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
        <i class="bi bi-building-fill"></i>
        <span>Departments</span>
    </a>

    <a href="{{ route('attendance.index') }}"
       class="sidebar-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check-fill"></i>
        <span>Attendance</span>
    </a>

    <a href="{{ route('reports.index') }}"
       class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-fill"></i>
        <span>Reports</span>
    </a>
</nav>

<!-- Bottom Admin Profile -->
<div class="sidebar-footer">
    <div class="admin-profile">
        <div class="admin-avatar">AU</div>
        <div class="lh-sm">
            <div class="fw-semibold small text-dark">Admin User</div>
            <div class="text-muted" style="font-size: 0.75rem;">Administrator</div>
        </div>
    </div>
</div>
