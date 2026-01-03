<!-- Header -->
<header class="bg-white shadow-sm border-bottom">
  <div class="container-fluid d-flex justify-content-between align-items-center py-2 px-3">

    <!-- Left: Brand + Mobile Toggle -->
    <div class="d-flex align-items-center">
      <!-- Offcanvas Toggle: visible on mobile only -->
      <button class="btn btn-light btn-sm me-2 d-md-none" type="button" data-bs-toggle="offcanvas"
        data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
        <i class="bi bi-list fs-4"></i>
      </button>
      <h5 class="fw-bold mb-0">Proctor Portal</h5>
    </div>

    <!-- Right: Navbar Links (hidden on mobile) -->
    <nav class="d-none d-md-flex align-items-center gap-2">
      <a href="home.php" class="btn btn-outline-primary">Home</a>
      <a href="subjectroom.php" class="btn btn-outline-primary">Courses</a>
      <a href="../index.php" class="btn btn-outline-danger d-flex align-items-center">
        <i class="bi bi-box-arrow-right me-1"></i> Logout
      </a>
    </nav>

  </div>
</header>

<!-- Offcanvas Sidebar -->
<div class="offcanvas offcanvas-start offcanvas-full" tabindex="-1" id="offcanvasSidebar"
    aria-labelledby="offcanvasSidebarLabel">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-semibold" id="offcanvasSidebarLabel">Student Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>

    <div class="offcanvas-body p-0">
        <aside class="sidebar flex-column h-100 w-100">
            <div class="text-center border-bottom p-4">
                <div class="avatar mx-auto mb-3">
                    <i class="bi bi-person-fill fs-1 text-primary"></i>
                </div>
                <h5 class="mb-1 fw-semibold text-dark">Aakash Ranga</h5>
                <p class="text-muted small">Developer</p>
            </div>

            <nav class="flex-grow-1 pt-3 px-4">
                <ul class="nav flex-column gap-3">
                    <li><a href="home.php" class="nav-link d-flex align-items-center px-3 py-2">
                            <i class="bi bi-grid-fill me-2"></i>Dashboard</a></li>
                    <li><a href="subjectroom.php" class="nav-link d-flex align-items-center px-3 py-2">
                            <i class="bi bi-book me-2"></i>Courses</a></li>
                    <li><a href="../index.php" class="nav-link active d-flex align-items-center px-3 py-2">
                            <i class="bi bi-file-earmark-text me-2"></i>Logout</a></li>
                </ul>
            </nav>
        </aside>
    </div>
</div>
