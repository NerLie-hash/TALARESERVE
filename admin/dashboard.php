<?php
    require('inc/essentials.php');
    require('../tala-backend/db_config.php');
    adminLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Dashboard</title>
    <?php require('inc/links.php'); ?>
    <link rel="stylesheet" href="css/common.css">
</head>
<body class="bg-light">

    <?php require('inc/header.php'); ?>

    <div class="container-fluid" id="main-content">
                
        <div class="dashboard-header">
            <div class="d-flex align-items-center justify-content-between">
                <h3 class="fw-bold mb-0">DASHBOARD</h3>
                <div class="text-muted">
                    <i class="bi bi-calendar-event me-2"></i>
                    <?php echo date('F d, Y'); ?>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-3">
            <!-- Total Users Card -->
            <div class="col-md-3 mb-3 fade-in-up" style="animation-delay: 0.1s;">
                <a href="users.php" class="text-decoration-none">
                    <div class="card stats-card text-white border-0 shadow" style="background: linear-gradient(135deg, #9acd32 0%, #7fb800 100%) !important;">
                        <div class="card-body p-4 position-relative">
                            <i class="bi bi-people-fill"></i>
                            <h6 class="mb-2">Total Users</h6>
                            <h1 class="mb-0">
                                <?php 
                                    $q = "SELECT COUNT(*) AS `count` FROM `user_cred`";
                                    $res = mysqli_query($con,$q);
                                    $data = mysqli_fetch_assoc($res);
                                    echo $data['count'];
                                ?>
                            </h1>
                            <small class="opacity-75">Registered members</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Total Bookings Card -->
            <div class="col-md-3 mb-3 fade-in-up" style="animation-delay: 0.2s;">
                <a href="bookings.php" class="text-decoration-none">
                    <div class="card stats-card text-white border-0 shadow" style="background: linear-gradient(135deg, #7fff00 0%, #6fdd00 100%) !important;">
                        <div class="card-body p-4 position-relative">
                            <i class="bi bi-calendar-check-fill"></i>
                            <h6 class="mb-2">Total Bookings</h6>
                            <h1 class="mb-0">
                                <?php 
                                    // Check if bookings table exists
                                    $table_check = mysqli_query($con, "SHOW TABLES LIKE 'bookings'");
                                    if(mysqli_num_rows($table_check) > 0) {
                                        $q = "SELECT COUNT(*) AS `count` FROM `bookings`";
                                        $res = mysqli_query($con,$q);
                                        $data = mysqli_fetch_assoc($res);
                                        echo $data['count'];
                                    } else {
                                        echo "0";
                                    }
                                ?>
                            </h1>
                            <small class="opacity-75">All time reservations</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Revenue Card -->
            <div class="col-md-3 mb-3 fade-in-up" style="animation-delay: 0.3s;">
                <a href="#" class="text-decoration-none">
                    <div class="card stats-card text-white border-0 shadow" style="background: linear-gradient(135deg, #ffeb3b 0%, #fdd835 100%) !important;">
                        <div class="card-body p-4 position-relative">
                            <i class="bi bi-currency-dollar"></i>
                            <h6 class="mb-2">Revenue (Month)</h6>
                            <h1 class="mb-0">
                                ₱<?php 
                                    // Check if bookings table exists
                                    if(mysqli_num_rows($table_check) > 0) {
                                        $q = "SELECT SUM(trans_amt) AS `total` FROM `bookings` 
                                              WHERE MONTH(datentime) = MONTH(CURRENT_DATE()) 
                                              AND YEAR(datentime) = YEAR(CURRENT_DATE())
                                              AND booking_status != 'cancelled'";
                                        $res = mysqli_query($con,$q);
                                        $data = mysqli_fetch_assoc($res);
                                        echo number_format($data['total'] ?? 0, 0);
                                    } else {
                                        echo "0";
                                    }
                                ?>
                            </h1>
                            <small class="opacity-75">This month's earnings</small>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Active Reservations Card -->
            <div class="col-md-3 mb-3 fade-in-up" style="animation-delay: 0.4s;">
                <a href="bookings.php" class="text-decoration-none">
                    <div class="card stats-card text-white border-0 shadow" style="background: linear-gradient(135deg, #cddc39 0%, #afb42b 100%) !important;">
                        <div class="card-body p-4 position-relative">
                            <i class="bi bi-clock-history"></i>
                            <h6 class="mb-2">Active Now</h6>
                            <h1 class="mb-0">
                                <?php 
                                    // Check if bookings table exists
                                    if(mysqli_num_rows($table_check) > 0) {
                                        $q = "SELECT COUNT(*) AS `count` FROM `bookings` 
                                              WHERE booking_status NOT IN ('completed', 'cancelled', 'rejected')";
                                        $res = mysqli_query($con,$q);
                                        $data = mysqli_fetch_assoc($res);
                                        echo $data['count'];
                                    } else {
                                        echo "0";
                                    }
                                ?>
                            </h1>
                            <small class="opacity-75">Current reservations</small>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm fade-in-up" style="animation-delay: 0.5s;">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="bi bi-activity text-primary me-2"></i>
                            Quick Actions
                        </h5>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="users.php" class="btn btn-outline-primary">
                                <i class="bi bi-people me-2"></i>Manage Users
                            </a>
                            <a href="bookings.php" class="btn btn-outline-success">
                                <i class="bi bi-calendar-check me-2"></i>View Bookings
                            </a>

                            <a href="settings.php" class="btn btn-outline-warning">
                                <i class="bi bi-gear me-2"></i>Settings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <?php require('inc/footer.php'); ?>
</body>
</html>
