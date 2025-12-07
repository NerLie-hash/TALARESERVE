<?php
/**
 * Admin Password Reset Script
 * Run this file to reset admin credentials
 * DELETE THIS FILE AFTER USE!
 */

require('tala-backend/db_config.php');

// New admin credentials
$new_username = 'admin@gmail.com';  // Change this if you want
$new_password = 'admin123';          // Change this to your desired password

// Hash the password
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

// Update admin credentials
$query = "UPDATE `admin_cred` SET `admin_name` = ?, `admin_pass` = ? WHERE `sr_no` = 1";
$stmt = mysqli_prepare($con, $query);
mysqli_stmt_bind_param($stmt, 'ss', $new_username, $hashed_password);

if(mysqli_stmt_execute($stmt)) {
    echo "<h2 style='color: green;'>✓ Admin credentials reset successfully!</h2>";
    echo "<p><strong>New Username:</strong> " . htmlspecialchars($new_username) . "</p>";
    echo "<p><strong>New Password:</strong> " . htmlspecialchars($new_password) . "</p>";
    echo "<p><a href='admin/login.php'>Go to Admin Login</a></p>";
    echo "<p style='color: red;'><strong>⚠️ DELETE THIS FILE (reset_admin.php) AFTER USE!</strong></p>";
} else {
    echo "<h2 style='color: red;'>✗ Failed to reset admin credentials</h2>";
    echo "<p>Error: " . mysqli_error($con) . "</p>";
}
?>
