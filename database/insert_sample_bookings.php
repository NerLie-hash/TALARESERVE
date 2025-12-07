<?php
// Script to insert sample booking data for testing
require_once(__DIR__ . '/../tala-backend/db_config.php');

echo "<h2>Insert Sample Booking Data</h2>";
echo "<hr>";

// Check if user exists
$result = mysqli_query($con, "SELECT id, name, email, phonenum FROM user_cred ORDER BY id ASC LIMIT 1");
if(mysqli_num_rows($result) == 0) {
    echo "<p style='color: red;'>❌ No users found in database. Please register a user first!</p>";
    echo "<p><a href='../index.php'>Go to Homepage to Register</a></p>";
    die();
}

$user = mysqli_fetch_assoc($result);
echo "<h3>Found User:</h3>";
echo "<p>ID: " . $user['id'] . "<br>";
echo "Name: " . $user['name'] . "<br>";
echo "Email: " . $user['email'] . "</p>";

// Insert sample bookings
echo "<h3>Inserting Sample Bookings...</h3>";

$bookings = [
    [
        'amenity_type' => 'VIP CABANA',
        'amenity_price' => 1500,
        'amenity_image' => '/tala/img/photos/444.jpg',
        'check_in' => date('Y-m-d', strtotime('+1 day')),
        'check_out' => date('Y-m-d', strtotime('+3 days')),
        'adults' => 2,
        'children' => 1,
        'total_days' => 2,
        'trans_amt' => 3600, // (1500 * 2) + (200 * 3)
        'booking_status' => 'pending',
        'special_requests' => 'Please prepare beach towels'
    ],
    [
        'amenity_type' => 'DELUXE CABANA',
        'amenity_price' => 1200,
        'amenity_image' => '/tala/img/photos/11.jpg',
        'check_in' => date('Y-m-d', strtotime('+5 days')),
        'check_out' => date('Y-m-d', strtotime('+7 days')),
        'adults' => 2,
        'children' => 0,
        'total_days' => 2,
        'trans_amt' => 2800, // (1200 * 2) + (200 * 2)
        'booking_status' => 'approved',
        'special_requests' => 'Early check-in requested'
    ],
    [
        'amenity_type' => 'PREMIUM BEACH BED',
        'amenity_price' => 800,
        'amenity_image' => '/tala/img/photos/10.webp',
        'check_in' => date('Y-m-d', strtotime('+10 days')),
        'check_out' => date('Y-m-d', strtotime('+11 days')),
        'adults' => 1,
        'children' => 0,
        'total_days' => 1,
        'trans_amt' => 1000, // (800 * 1) + (200 * 1)
        'booking_status' => 'confirmed',
        'special_requests' => ''
    ]
];

$inserted = 0;
foreach($bookings as $booking) {
    $query = "INSERT INTO `bookings` (`user_id`, `user_name`, `user_email`, `user_phone`, 
              `amenity_type`, `amenity_price`, `amenity_image`, `check_in`, `check_out`, `adults`, `children`, 
              `total_days`, `trans_amt`, `booking_status`, `special_requests`) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $values = [
        $user['id'],
        $user['name'],
        $user['email'],
        $user['phonenum'],
        $booking['amenity_type'],
        $booking['amenity_price'],
        $booking['amenity_image'],
        $booking['check_in'],
        $booking['check_out'],
        $booking['adults'],
        $booking['children'],
        $booking['total_days'],
        $booking['trans_amt'],
        $booking['booking_status'],
        $booking['special_requests']
    ];
    
    $result = insert($query, $values, 'issssdsssiiidss');
    if($result) {
        echo "✅ Inserted: " . $booking['amenity_type'] . " (Status: " . $booking['booking_status'] . ")<br>";
        $inserted++;
    } else {
        echo "❌ Failed to insert: " . $booking['amenity_type'] . "<br>";
    }
}

echo "<hr>";
echo "<h3>Summary</h3>";
echo "<p>Successfully inserted <strong>$inserted</strong> sample bookings.</p>";
echo "<p><a href='diagnostics.php'>View Diagnostics</a> | <a href='../index.php'>Go to Homepage</a></p>";

mysqli_close($con);
?>
