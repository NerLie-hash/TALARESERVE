<?php
require('tala-backend/db_config.php');

$email = 'debug@example.com';
$user = select("SELECT * FROM user_cred WHERE email = ?", [$email], "s");
$u_fetch = mysqli_fetch_assoc($user);

echo "<h3>Debug User:</h3>";
print_r($u_fetch);

echo "<h3>Bookings for User ID " . $u_fetch['id'] . ":</h3>";
$bookings = select("SELECT * FROM bookings WHERE user_id = ?", [$u_fetch['id']], "i");
while($row = mysqli_fetch_assoc($bookings)){
    print_r($row);
    echo "<br>";
}

echo "<h3>All Bookings (First 5):</h3>";
$all = selectAll('bookings');
$count = 0;
while($row = mysqli_fetch_assoc($all)){
    if($count >= 5) break;
    print_r($row);
    echo "<br>";
    $count++;
}
?>
