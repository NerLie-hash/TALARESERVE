<?php
// Test to directly call get_user_bookings as if it was called via AJAX
header('Content-Type: text/plain');

session_start();  // Start session first

// Simulate a logged in user (ID 10)
$_SESSION['login'] = true;
$_SESSION['uId'] = 10;

require_once('../tala-backend/db_config.php');

echo "=== Testing Booking Fetch ===\n\n";
echo "Simulating logged in user with ID: 10\n\n";

$user_id = 10;

echo "Running query: SELECT * FROM bookings WHERE user_id = $user_id ORDER BY datentime DESC\n\n";

$result = mysqli_query($con, "SELECT * FROM bookings WHERE user_id = $user_id ORDER BY datentime DESC");

if($result){
    $count = mysqli_num_rows($result);
    echo "Query returned: $count rows\n\n";
    
    if($count > 0){
        echo "=== Bookings Found ===\n";
        while($row = mysqli_fetch_assoc($result)){
            echo "Booking ID: " . $row['booking_id'] . "\n";
            echo "  Amenity: " . $row['amenity_type'] . "\n";
            echo "  Check-in: " . $row['check_in'] . "\n";
            echo "  Check-out: " . $row['check_out'] . "\n";
            echo "  Amount: ₱" . $row['trans_amt'] . "\n";
            echo "  Status: " . $row['booking_status'] . "\n";
            echo "  Date: " . $row['datentime'] . "\n";
            echo "---\n";
        }
    } else {
        echo "No bookings found for user ID 10!\n";
    }
} else {
    echo "Query failed: " . mysqli_error($con) . "\n";
}

// Now check what the actual select function returns with prepared statement
echo "\n=== Using prepared statement (select function) ===\n";
$query = "SELECT * FROM `bookings` WHERE `user_id` = ? ORDER BY `datentime` DESC";
$res = select($query, [$user_id], 'i');

if($res){
    $bookings = [];
    while($row = mysqli_fetch_assoc($res)){
        $bookings[] = $row;
    }
    echo "Found " . count($bookings) . " bookings via select() function\n";
    
    // Output as JSON to simulate AJAX response
    echo "\n=== JSON Response (what frontend should receive) ===\n";
    echo json_encode(['status' => 'success', 'message' => 'Bookings Fetched', 'data' => $bookings], JSON_PRETTY_PRINT);
} else {
    echo "select() function returned false\n";
}
?>
