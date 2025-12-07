<?php
require('tala-backend/db_config.php');

$name = 'Debug User';
$email = 'debug@example.com';
$phone = '09999999999';
$pass = 'password';
$enc_pass = password_hash($pass, PASSWORD_BCRYPT);

// Check if exists
$check = select("SELECT * FROM user_cred WHERE email = ?", [$email], "s");
if(mysqli_num_rows($check) > 0){
    echo "User already exists. Updating password...<br>";
    // Update password to be sure
    $update = update("UPDATE user_cred SET password = ?, is_verified=1, status=1 WHERE email = ?", [$enc_pass, $email], "ss");
    if($update){
        echo "Password updated successfully to 'password'.<br>";
    } else {
        echo "Failed to update password (maybe it was already the same).<br>";
    }
} else {
    echo "User does not exist. Creating...<br>";
    $query = "INSERT INTO user_cred (name, email, address, phonenum, pincode, dob, profile, password, is_verified, status) VALUES (?,?,?,?,?,?,?,?,?,?)";
    $values = [$name, $email, 'Address', $phone, '1234', '1990-01-01', '', $enc_pass, 1, 1];
    if(insert($query, $values, 'ssssssssii')){
        echo "User created successfully with password 'password'.<br>";
    } else {
        echo "Failed to create user.<br>";
    }
}
?>
