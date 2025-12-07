<?php
require('../tala-backend/db_config.php');

// First clear the existing amenities to avoid duplicates
mysqli_query($con, "TRUNCATE TABLE amenities");
echo "Cleared existing amenities.<br>";

// Insert ALL amenities from the frontend
$amenities = [
    [
        'name' => 'VIP CABANA',
        'price' => 1500.00,
        'description' => 'Premium cabana with rattan loungers and exclusive amenities for a relaxing day. Features: 1 Round CABANA, 1 Square Table, 2 Beach Bed, 1 Mini Table. Facilities: WiFi, A/C, Beach Service.',
        'icon' => '444.jpg'
    ],
    [
        'name' => 'VIP CABANA',
        'price' => 1500.00,
        'description' => 'Elegant outdoor dining setup with round table and chairs, perfect for gatherings. Features: 1 Round CABANA, 1 Square Table, 2 Beach Bed, 1 Mini Table. Facilities: WiFi, A/C, Beach Service.',
        'icon' => '11.jpg'
    ],
    [
        'name' => 'VIP CABANA',
        'price' => 1500.00,
        'description' => 'Open-air seating area with white folding chairs and table, ideal for events. Features: 1 Round CABANA, 1 Square Table, 2 Beach Bed, 1 Mini Table. Facilities: WiFi, A/C, Beach Service.',
        'icon' => '10.webp'
    ],
    [
        'name' => 'DELUXE CABANA',
        'price' => 1200.00,
        'description' => 'Comfortable cabana with cozy seating. Features: 1 Square CABANA, 1 Square Table, 1 Beach Bed, 1 Mini Table. Facilities: WiFi, Fan, Cooler Access.',
        'icon' => '444.jpg'
    ],
    [
        'name' => 'PREMIUM BEACH BED',
        'price' => 800.00,
        'description' => 'Large comfortable beach bed with umbrella shade. Features: 1 Large Beach Bed, 1 Umbrella, Towels. Facilities: Beach Service, Locker Access.',
        'icon' => '11.jpg'
    ],
    [
        'name' => 'STANDARD BEACH BED',
        'price' => 500.00,
        'description' => 'Basic beach bed with umbrella for a simple relaxing day. Features: 1 Beach Bed, 1 Umbrella. Facilities: Basic Service.',
        'icon' => '10.webp'
    ]
];

$inserted = 0;
foreach ($amenities as $amenity) {
    $sql = "INSERT INTO `amenities` (`name`, `price`, `description`, `icon`) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($con, $sql);
    mysqli_stmt_bind_param($stmt, 'sdss', $amenity['name'], $amenity['price'], $amenity['description'], $amenity['icon']);
    
    if (mysqli_stmt_execute($stmt)) {
        $inserted++;
        echo "Inserted: " . $amenity['name'] . " - ₱" . $amenity['price'] . " (" . $amenity['icon'] . ")<br>";
    } else {
        echo "Failed to insert: " . $amenity['name'] . " - " . mysqli_error($con) . "<br>";
    }
    mysqli_stmt_close($stmt);
}

echo "<br><strong>Successfully inserted $inserted amenities!</strong>";
echo "<br><br><a href='../admin/amenities.php' class='btn btn-primary'>Go to Admin Amenities</a>";
?>
