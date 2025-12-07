<?php
header('Content-Type: text/plain');
require('tala-backend/db_config.php');

echo "=== Checking Bookings Table ===\n\n";

// Check if table exists
$tables = mysqli_query($con, "SHOW TABLES LIKE 'bookings'");
if (mysqli_num_rows($tables) > 0) {
    echo "Bookings table exists!\n\n";
    
    // Show table structure
    echo "Table Structure:\n";
    $desc = mysqli_query($con, "DESCRIBE bookings");
    while ($col = mysqli_fetch_assoc($desc)) {
        echo "  - " . $col['Field'] . " (" . $col['Type'] . ") " . ($col['Null'] === 'NO' ? 'NOT NULL' : 'NULLABLE') . "\n";
    }
    
    echo "\n=== All Bookings (ordered by newest first) ===\n";
    $result = mysqli_query($con, "SELECT * FROM bookings ORDER BY booking_id DESC LIMIT 20");
    
    if ($result && mysqli_num_rows($result) > 0) {
        echo "Found " . mysqli_num_rows($result) . " bookings:\n\n";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "Booking ID: " . $row['booking_id'] . "\n";
            echo "  User ID: " . $row['user_id'] . "\n";
            echo "  User Name: " . $row['user_name'] . "\n";
            echo "  Amenity: " . $row['amenity_type'] . "\n";
            echo "  Status: " . $row['booking_status'] . "\n";
            echo "  Check-in: " . $row['check_in'] . "\n";
            echo "  Check-out: " . $row['check_out'] . "\n";
            echo "  Amount: ₱" . $row['trans_amt'] . "\n";
            echo "  Date: " . $row['datentime'] . "\n";
            echo "---\n";
        }
    } else {
        echo "No bookings found in the database!\n";
    }
    
    // Show bookings per user
    echo "\n=== Bookings Count Per User ===\n";
    $user_bookings = mysqli_query($con, "SELECT user_id, user_name, COUNT(*) as count FROM bookings GROUP BY user_id ORDER BY count DESC");
    while ($ub = mysqli_fetch_assoc($user_bookings)) {
        echo "User ID " . $ub['user_id'] . " (" . $ub['user_name'] . "): " . $ub['count'] . " bookings\n";
    }
} else {
    echo "Bookings table does NOT exist!\n";
}

// Check user_cred table
echo "\n=== Users in user_cred ===\n";
$users = mysqli_query($con, "SELECT id, name, email FROM user_cred");
if ($users && mysqli_num_rows($users) > 0) {
    while ($user = mysqli_fetch_assoc($users)) {
        echo "User ID: " . $user['id'] . " - " . $user['name'] . " (" . $user['email'] . ")\n";
    }
} else {
    echo "No users found!\n";
}

// Check current session
echo "\n=== Session Info ===\n";
session_start();
if(isset($_SESSION['login']) && $_SESSION['login'] == true){
    echo "Logged in as: " . $_SESSION['uName'] . " (ID: " . $_SESSION['uId'] . ")\n";
    echo "Email: " . $_SESSION['uEmail'] . "\n";
    
    // Count bookings for this user
    $my_bookings = mysqli_query($con, "SELECT COUNT(*) as count FROM bookings WHERE user_id = " . $_SESSION['uId']);
    $count = mysqli_fetch_assoc($my_bookings)['count'];
    echo "Your bookings count: " . $count . "\n";
} else {
    echo "Not logged in!\n";
}
?>
