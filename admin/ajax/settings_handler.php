<?php
require('../inc/essentials.php');
require('../../tala-backend/db_config.php');

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
if(!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] !== true) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

// Update Admin Account
if(isset($_POST['update_admin'])) {
    $admin_name = trim($_POST['admin_name']);
    $admin_email = trim($_POST['admin_email']);
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Get current admin ID from session
    $admin_id = $_SESSION['adminId'] ?? 1;
    
    // If changing password
    if(!empty($new_password)) {
        // Check if current password is provided
        if(empty($current_password)) {
            echo json_encode(['status' => 'error', 'message' => 'Current password is required to change password']);
            exit;
        }
        
        // Verify passwords match
        if($new_password !== $confirm_password) {
            echo json_encode(['status' => 'error', 'message' => 'New passwords do not match']);
            exit;
        }
        
        // Verify current password - check both hashed and plain text for compatibility
        $verify_query = "SELECT * FROM `admin_cred` WHERE `sr_no` = ?";
        $verify_result = select($verify_query, [$admin_id], 'i');
        
        if($verify_result && mysqli_num_rows($verify_result) > 0) {
            $admin_data = mysqli_fetch_assoc($verify_result);
            $stored_pass = $admin_data['admin_pass'];
            
            // Check if password matches (support both hashed and plain text)
            $pass_valid = false;
            if(password_verify($current_password, $stored_pass)) {
                $pass_valid = true;
            } elseif($current_password === $stored_pass) {
                $pass_valid = true;
            }
            
            if(!$pass_valid) {
                echo json_encode(['status' => 'error', 'message' => 'Current password is incorrect']);
                exit;
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Admin account not found']);
            exit;
        }
        
        // Hash new password and update
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_query = "UPDATE `admin_cred` SET `admin_name` = ?, `admin_pass` = ? WHERE `sr_no` = ?";
        $result = update($update_query, [$admin_email, $hashed_password, $admin_id], 'ssi');
        
        if($result) {
            $_SESSION['adminName'] = $admin_name;
            $_SESSION['adminEmail'] = $admin_email;
            echo json_encode(['status' => 'success', 'message' => 'Admin account and password updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update admin account']);
        }
    } else {
        // Just update name/email without password change
        // Note: admin_cred table uses admin_name as the email/login
        $update_query = "UPDATE `admin_cred` SET `admin_name` = ? WHERE `sr_no` = ?";
        $result = update($update_query, [$admin_email, $admin_id], 'si');
        
        if($result) {
            $_SESSION['adminName'] = $admin_name;
            $_SESSION['adminEmail'] = $admin_email;
            echo json_encode(['status' => 'success', 'message' => 'Admin account updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update admin account']);
        }
    }
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
?>
