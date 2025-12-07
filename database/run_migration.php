<?php
// Migration script to update bookings table
require_once(__DIR__ . '/../tala-backend/db_config.php');

echo "Starting database migration...\n";

// Add amenity_image column if it doesn't exist
$sql1 = "ALTER TABLE `bookings` ADD COLUMN `amenity_image` VARCHAR(255) DEFAULT NULL AFTER `amenity_price`";
if(mysqli_query($con, $sql1)) {
    echo "✓ Added amenity_image column successfully\n";
} else {
    // Check if column already exists
    if(strpos(mysqli_error($con), 'Duplicate column name') !== false) {
        echo "✓ amenity_image column already exists\n";
    } else {
        echo "✗ Error adding amenity_image column: " . mysqli_error($con) . "\n";
    }
}

// Update booking_status ENUM to include all statuses
$sql2 = "ALTER TABLE `bookings` MODIFY COLUMN `booking_status` ENUM('pending','approved','confirmed','rejected','cancelled','completed') NOT NULL DEFAULT 'pending'";
if(mysqli_query($con, $sql2)) {
    echo "✓ Updated booking_status ENUM successfully\n";
} else {
    echo "✗ Error updating booking_status ENUM: " . mysqli_error($con) . "\n";
}

echo "\nMigration completed!\n";
echo "\nVerifying changes...\n";

// Verify the changes
$result = mysqli_query($con, "DESCRIBE bookings");
echo "\nBookings table structure:\n";
echo str_repeat("-", 80) . "\n";
printf("%-20s %-30s %-10s\n", "Field", "Type", "Null");
echo str_repeat("-", 80) . "\n";
while($row = mysqli_fetch_assoc($result)) {
    printf("%-20s %-30s %-10s\n", $row['Field'], $row['Type'], $row['Null']);
}
echo str_repeat("-", 80) . "\n";

mysqli_close($con);
?>
