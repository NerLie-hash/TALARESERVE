<?php
require_once('tala-backend/db_config.php');

echo "<h2>All Bookings</h2>";
$res = select("SELECT * FROM bookings", [], "");
if(mysqli_num_rows($res) > 0){
    echo "<table border='1'><tr><th>ID</th><th>User ID</th><th>Amenity</th><th>Status</th></tr>";
    while($row = mysqli_fetch_assoc($res)){
        echo "<tr><td>{$row['booking_id']}</td><td>{$row['user_id']}</td><td>{$row['amenity_type']}</td><td>{$row['booking_status']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "No bookings found in database.";
}

echo "<h2>Users</h2>";
$res = select("SELECT * FROM users", [], "");
if(mysqli_num_rows($res) > 0){
    echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Email</th></tr>";
    while($row = mysqli_fetch_assoc($res)){
        echo "<tr><td>{$row['id']}</td><td>{$row['name']}</td><td>{$row['email']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "No users found.";
}
?>
