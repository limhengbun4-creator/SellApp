<header class="app-header">
    <div class="d-flex align-items-center gap-2 gap-sm-3">
        <!-- Mobile Sidebar Toggle Button -->
        <button class="btn header-icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Toggle menu">
            <i class="bi bi-list fs-5"></i>
        </button>

        <div>
            <h1 class="h5 fw-bold mb-0">{{ $pageTitle }}</h1>
            <small class="text-muted d-none d-sm-inline">Manage employees, departments, and attendance</small>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2">
        <!-- Visual Header Icons -->
        <button type="button" class="header-icon-btn" title="Notifications" aria-label="Notifications">
            <i class="bi bi-bell"></i>
            <span class="header-dot"></span>
        </button>

        <button type="button" class="header-icon-btn d-none d-sm-inline-flex" title="Messages" aria-label="Messages">
            <i class="bi bi-envelope"></i>
        </button>

        <button type="button" class="header-icon-btn d-none d-md-inline-flex" title="Settings" aria-label="Settings">
            <i class="bi bi-gear"></i>
        </button>

        <!-- Visual-only LogOut Button -->
        <button type="button" class="btn btn-logout d-inline-flex align-items-center gap-1 ms-1" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-right"></i>
            <span class="d-none d-sm-inline">LogOut</span>
        </button>
    </div>
</header>
