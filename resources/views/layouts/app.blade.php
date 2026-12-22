<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $pageTitle ?? 'Dashboard') - Staff Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom App Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="app-wrapper">
        <!-- Desktop Fixed Sidebar -->
        <aside class="app-sidebar desktop-sidebar">
            @include('partials.sidebar')
        </aside>

        <!-- Mobile Offcanvas Sidebar -->
        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar" style="width: 260px;">
            <div class="offcanvas-body p-0 d-flex flex-column h-100">
                @include('partials.sidebar', ['isMobile' => true])
            </div>
        </div>

        <!-- Main Area -->
        <div class="app-main">
            @include('partials.header', ['pageTitle' => $pageTitle ?? 'Dashboard'])

            <main class="container-fluid px-3 px-lg-4 py-4">
                <!-- Purple Gradient Welcome Banner -->
                @include('partials.banner', ['greeting' => $greeting ?? \App\Data\StaffData::greeting()])

                <!-- Flash Messages -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mt-3 mb-0" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mt-3 mb-0" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Page Content -->
                <div class="mt-4">
                    @yield('content')
                </div>
            </main>

            @include('partials.footer')
        </div>
    </div>

    <!-- Visual-only LogOut Modal -->
    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-body text-center p-4">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger" style="width: 52px; height: 52px;">
                        <i class="bi bi-box-arrow-right fs-4"></i>
                    </div>
                    <h6 class="fw-bold mb-1" id="logoutModalLabel">Log Out</h6>
                    <p class="text-muted small mb-3">This LogOut button is visual only (no authentication required).</p>
                    <button type="button" class="btn btn-purple btn-sm px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
