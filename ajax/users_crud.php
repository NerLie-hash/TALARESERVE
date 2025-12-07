<?php
require('../tala-backend/db_config.php');

// Toggle user status
if(isset($_POST['toggle_status'])) {
    $user_id = $_POST['user_id'];
    $status = $_POST['status'];
    
    $query = "UPDATE user_cred SET status = ? WHERE id = ?";
    $result = update($query, [$status, $user_id], 'ii');
    
    echo $result ? '1' : '0';
    exit;
}

// View user details
if(isset($_POST['view_user'])) {
    $user_id = $_POST['user_id'];
    
    $query = "SELECT * FROM user_cred WHERE id = ?";
    $result = select($query, [$user_id], 'i');
    
    if(mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        
        $status_badge = $user['status'] == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
        $verified_badge = $user['is_verified'] == 1 ? '<span class="badge bg-success">Verified</span>' : '<span class="badge bg-warning">Not Verified</span>';
        
        echo <<<HTML
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>Name:</strong><br>
                    {$user['name']}
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Email:</strong><br>
                    {$user['email']}
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Phone Number:</strong><br>
                    {$user['phonenum']}
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Date of Birth:</strong><br>
                    {$user['dob']}
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Address:</strong><br>
                    {$user['address']}
                </div>
                <div class="col-md-6 mb-3">
                    <strong>PIN Code:</strong><br>
                    {$user['pincode']}
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Status:</strong><br>
                    {$status_badge}
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Verification:</strong><br>
                    {$verified_badge}
                </div>
                <div class="col-12 mb-3">
                    <strong>Registered On:</strong><br>
                    {$user['datentime']}
                </div>
            </div>
        </div>
HTML;
    } else {
        echo '<div class="alert alert-danger">User not found!</div>';
    }
    exit;
}

// Delete user
if(isset($_POST['delete_user'])) {
    $user_id = $_POST['user_id'];
    
    $query = "DELETE FROM user_cred WHERE id = ?";
    $result = delete($query, [$user_id], 'i');
    
    echo $result ? '1' : '0';
    exit;
}
?>
