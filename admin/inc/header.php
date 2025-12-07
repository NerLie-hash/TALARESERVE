<div class="container-fluid text-light p-3 d-flex align-items-center justify-content-between sticky-top" id="admin-header">
    <h3 class="mb-0 h-font fw-bold">TALA ADMIN</h3>
    <a href="logout.php" class="btn btn-light btn-sm fw-bold">LOG OUT</a>
</div>

<div class="" id="dashboard-menu">
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid flex-lg-column align-items-stretch">
            <h5 class="mt-2 text-light text-center fw-bold ls-1">ADMIN PANEL</h5>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminDropdown" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse flex-column align-items-stretch mt-2" id="adminDropdown">
                <ul class="nav nav-pills flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="dashboard.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="users.php">
                            <i class="bi bi-people"></i> Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="bookings.php">
                            <i class="bi bi-calendar-check"></i> Bookings
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="amenities.php">
                            <i class="bi bi-house-door"></i> Amenities
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="settings.php">
                            <i class="bi bi-gear"></i> Settings
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>
