<?php
require('../tala-backend/db_config.php');

// Add one more VIP CABANA
$sql = "INSERT INTO `amenities` (`name`, `price`, `description`, `icon`) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($con, $sql);

$name = 'VIP CABANA';
$price = 1500.00;
$description = 'Exclusive VIP cabana with premium amenities, perfect for special occasions. Features: 1 Round CABANA, 1 Square Table, 2 Beach Bed, 1 Mini Table. Facilities: WiFi, A/C, Beach Service.';
$icon = '444.jpg';

mysqli_stmt_bind_param($stmt, 'sdss', $name, $price, $description, $icon);

if (mysqli_stmt_execute($stmt)) {
    echo "Successfully added 1 more VIP CABANA!<br>";
    echo "<br><a href='../admin/amenities.php'>Go to Admin Amenities</a>";
    echo " | <a href='../index.php'>Go to Frontend</a>";
} else {
    echo "Failed to add: " . mysqli_error($con);
}
mysqli_stmt_close($stmt);
?>
