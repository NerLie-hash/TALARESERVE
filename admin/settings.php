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
    <title>Admin Panel - Settings</title>
    <?php require('inc/links.php'); ?>
    <link rel="stylesheet" href="css/common.css">
</head>
<body class="bg-light">

    <?php require('inc/header.php'); ?>

    <div class="container-fluid" id="main-content">
                
        <div class="d-flex align-items-center justify-content-between mb-4">
            <h3 class="fw-bold">SETTINGS</h3>
            <div class="text-muted">
                <i class="bi bi-gear-fill me-2"></i>
                System Configuration
            </div>
        </div>

        <div class="row">
            <!-- Site Settings -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm fade-in-up">
                    <div class="card-header bg-gradient-teal text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-globe me-2"></i>
                            Site Settings
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="site-settings-form">
                            <div class="mb-3">
                                <label class="form-label">Site Name</label>
                                <input type="text" class="form-control" name="site_name" value="TALA Beach Reservation" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contact Email</label>
                                <input type="email" class="form-control" name="contact_email" placeholder="admin@talabeach.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contact Phone</label>
                                <input type="text" class="form-control" name="contact_phone" placeholder="+63 123 456 7890" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="2" placeholder="Beach Resort Address"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Site Status</label>
                                <select class="form-select" name="site_status">
                                    <option value="1">Active - Accepting Bookings</option>
                                    <option value="0">Maintenance Mode</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Save Changes
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Booking Settings -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm fade-in-up" style="animation-delay: 0.1s;">
                    <div class="card-header bg-gradient-purple text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar-check me-2"></i>
                            Booking Settings
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="booking-settings-form">
                            <div class="mb-3">
                                <label class="form-label">Minimum Booking Days</label>
                                <input type="number" class="form-control" name="min_booking_days" value="1" min="1" required>
                                <small class="text-muted">Minimum number of days for a booking</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Maximum Booking Days</label>
                                <input type="number" class="form-control" name="max_booking_days" value="30" min="1" required>
                                <small class="text-muted">Maximum number of days for a booking</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Advance Booking Days</label>
                                <input type="number" class="form-control" name="advance_booking_days" value="90" min="1" required>
                                <small class="text-muted">How many days in advance can users book</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Cancellation Policy (Hours)</label>
                                <input type="number" class="form-control" name="cancellation_hours" value="24" min="0" required>
                                <small class="text-muted">Hours before check-in to allow cancellation</small>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Save Changes
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Admin Account Management -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm fade-in-up" style="animation-delay: 0.2s;">
                    <div class="card-header bg-gradient-orange text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-person-gear me-2"></i>
                            Admin Account
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="admin-account-form">
                            <div class="mb-3">
                                <label class="form-label">Admin Name</label>
                                <input type="text" class="form-control" name="admin_name" value="<?php echo $_SESSION['adminName'] ?? 'Admin'; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Admin Email</label>
                                <input type="email" class="form-control" name="admin_email" value="<?php echo $_SESSION['adminEmail'] ?? ''; ?>" required>
                            </div>
                            <hr>
                            <h6 class="mb-3">Change Password</h6>
                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" class="form-control" name="current_password" placeholder="Enter current password">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control" name="new_password" placeholder="Enter new password">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" name="confirm_password" placeholder="Confirm new password">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Update Account
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- System Information -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm fade-in-up" style="animation-delay: 0.3s;">
                    <div class="card-header bg-gradient-blue text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            System Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>PHP Version:</strong></td>
                                <td><?php echo phpversion(); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Server Software:</strong></td>
                                <td><?php echo $_SERVER['SERVER_SOFTWARE']; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Database:</strong></td>
                                <td>
                                    <?php 
                                        $db_version = mysqli_get_server_info($con);
                                        echo "MySQL $db_version";
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Total Users:</strong></td>
                                <td>
                                    <?php 
                                        $q = "SELECT COUNT(*) AS count FROM user_cred";
                                        $res = mysqli_query($con, $q);
                                        $data = mysqli_fetch_assoc($res);
                                        echo $data['count'];
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Total Bookings:</strong></td>
                                <td>
                                    <?php 
                                        $table_check = mysqli_query($con, "SHOW TABLES LIKE 'bookings'");
                                        if(mysqli_num_rows($table_check) > 0) {
                                            $q = "SELECT COUNT(*) AS count FROM bookings";
                                            $res = mysqli_query($con, $q);
                                            $data = mysqli_fetch_assoc($res);
                                            echo $data['count'];
                                        } else {
                                            echo "0";
                                        }
                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Last Login:</strong></td>
                                <td><?php echo date('F d, Y h:i A'); ?></td>
                            </tr>
                        </table>
                        
                        <hr>
                        
                        <h6 class="mb-3">Database Maintenance</h6>
                        <div class="d-flex gap-2 flex-wrap">
                            <button class="btn btn-outline-info btn-sm" onclick="backupDatabase()">
                                <i class="bi bi-download me-1"></i>Backup Database
                            </button>
                            <button class="btn btn-outline-warning btn-sm" onclick="clearCache()">
                                <i class="bi bi-trash me-1"></i>Clear Cache
                            </button>
                            <button class="btn btn-outline-danger btn-sm" onclick="resetTestData()">
                                <i class="bi bi-arrow-clockwise me-1"></i>Reset Test Data
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <?php require('inc/footer.php'); ?>

    <script>
        // Site Settings Form
        document.getElementById('site-settings-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Site settings saved successfully! (This is a demo - implement AJAX handler)');
        });

        // Booking Settings Form
        document.getElementById('booking-settings-form').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Booking settings saved successfully! (This is a demo - implement AJAX handler)');
        });

        // Admin Account Form
        document.getElementById('admin-account-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            let newPass = document.querySelector('input[name="new_password"]').value;
            let confirmPass = document.querySelector('input[name="confirm_password"]').value;
            
            if(newPass && newPass !== confirmPass) {
                alert('New passwords do not match!');
                return;
            }
            
            let formData = new FormData(this);
            formData.append('update_admin', '1');
            
            let xhr = new XMLHttpRequest();
            xhr.open('POST', 'ajax/settings_handler.php', true);
            
            xhr.onload = function() {
                try {
                    let response = JSON.parse(this.responseText);
                    if(response.status === 'success') {
                        alert(response.message);
                        // Clear password fields
                        document.querySelector('input[name="current_password"]').value = '';
                        document.querySelector('input[name="new_password"]').value = '';
                        document.querySelector('input[name="confirm_password"]').value = '';
                    } else {
                        alert('Error: ' + response.message);
                    }
                } catch(e) {
                    alert('Error processing response');
                }
            };
            
            xhr.send(formData);
        });

        // Database Backup
        function backupDatabase() {
            if(confirm('Create a backup of the database?')) {
                alert('Database backup created! (This is a demo - implement actual backup)');
            }
        }

        // Clear Cache
        function clearCache() {
            if(confirm('Clear all cached data?')) {
                alert('Cache cleared successfully! (This is a demo - implement actual cache clearing)');
            }
        }

        // Reset Test Data
        function resetTestData() {
            if(confirm('WARNING: This will delete all test bookings and reset the database. Are you sure?')) {
                alert('Test data reset! (This is a demo - implement actual reset)');
            }
        }
    </script>
</body>
</html>
