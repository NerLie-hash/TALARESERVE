<?php
require_once('tala-backend/db_config.php');

// Check if admin with email exists
$check = select("SELECT * FROM `admin_cred` WHERE `admin_name`=?", ['admin@gmail.com'], 's');

if(mysqli_num_rows($check) > 0) {
    echo "Admin user 'admin@gmail.com' already exists!";
} else {
    // Insert new admin
    $query = "INSERT INTO `admin_cred` (`admin_name`, `admin_pass`) VALUES (?, ?)";
    $result = insert($query, ['admin@gmail.com', '12345'], 'ss');
    
    if($result) {
        echo "Admin user created successfully!<br>";
        echo "Username: admin@gmail.com<br>";
        echo "Password: 12345<br>";
    } else {
        echo "Failed to create admin user.";
    }
}
?>
