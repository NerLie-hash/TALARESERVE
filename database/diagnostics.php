<?php
// Diagnostic script to check bookings and database
require_once(__DIR__ . '/../tala-backend/db_config.php');

echo "<h2>TALA Booking System Diagnostics</h2>";
echo "<hr>";

// 1. Check database connection
echo "<h3>1. Database Connection</h3>";
if($con) {
    echo "✅ Connected to database: tala_db<br>";
} else {
    echo "❌ Database connection failed<br>";
    die();
}

// 2. Check bookings table structure
echo "<h3>2. Bookings Table Structure</h3>";
$result = mysqli_query($con, "DESCRIBE bookings");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $row['Field'] . "</td>";
    echo "<td>" . $row['Type'] . "</td>";
    echo "<td>" . $row['Null'] . "</td>";
    echo "<td>" . $row['Key'] . "</td>";
    echo "<td>" . $row['Default'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// 3. Check for booking records
echo "<h3>3. Booking Records</h3>";
$result = mysqli_query($con, "SELECT COUNT(*) as total FROM bookings");
$row = mysqli_fetch_assoc($result);
echo "Total bookings in database: <strong>" . $row['total'] . "</strong><br><br>";

if($row['total'] > 0) {
    echo "<h4>All Bookings:</h4>";
    $result = mysqli_query($con, "SELECT booking_id, user_id, user_name, amenity_type, booking_status, check_in, check_out, trans_amt, datentime FROM bookings ORDER BY datentime DESC");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>User ID</th><th>User Name</th><th>Amenity</th><th>Status</th><th>Check-in</th><th>Check-out</th><th>Amount</th><th>Created</th></tr>";
    while($booking = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $booking['booking_id'] . "</td>";
        echo "<td>" . $booking['user_id'] . "</td>";
        echo "<td>" . $booking['user_name'] . "</td>";
        echo "<td>" . $booking['amenity_type'] . "</td>";
        echo "<td><strong>" . $booking['booking_status'] . "</strong></td>";
        echo "<td>" . $booking['check_in'] . "</td>";
        echo "<td>" . $booking['check_out'] . "</td>";
        echo "<td>₱" . number_format($booking['trans_amt'], 2) . "</td>";
        echo "<td>" . $booking['datentime'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: orange;'>⚠️ No bookings found in database. Create a booking first!</p>";
}

// 4. Check users
echo "<h3>4. User Accounts</h3>";
$result = mysqli_query($con, "SELECT COUNT(*) as total FROM user_cred");
$row = mysqli_fetch_assoc($result);
echo "Total users in database: <strong>" . $row['total'] . "</strong><br><br>";

if($row['total'] > 0) {
    $result = mysqli_query($con, "SELECT id, name, email, phonenum, status FROM user_cred ORDER BY id DESC LIMIT 10");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Status</th></tr>";
    while($user = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . $user['name'] . "</td>";
        echo "<td>" . $user['email'] . "</td>";
        echo "<td>" . $user['phonenum'] . "</td>";
        echo "<td>" . $user['status'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

// 5. Test AJAX endpoint
echo "<h3>5. Test AJAX Endpoint</h3>";
echo "<p>Testing if booking_handler.php can fetch bookings...</p>";
echo "<button onclick='testAjax()'>Test Get Bookings (User ID: 1)</button>";
echo "<div id='ajax-result' style='margin-top: 10px; padding: 10px; background: #f0f0f0;'></div>";

echo "<script>
function testAjax() {
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '../ajax/booking_handler.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        document.getElementById('ajax-result').innerHTML = '<h4>Response:</h4><pre>' + this.responseText + '</pre>';
    };
    
    xhr.onerror = function() {
        document.getElementById('ajax-result').innerHTML = '<p style=\"color: red;\">❌ AJAX request failed</p>';
    };
    
    xhr.send('get_user_bookings=1');
}
</script>";

mysqli_close($con);
?>
