<?php
require('../tala-backend/db_config.php');
session_start();

echo "<h1>Debug Bookings</h1>";

echo "<h2>Session</h2>";
echo "<pre>";
var_dump($_SESSION);
echo "</pre>";

echo "<h2>All Bookings in DB</h2>";
$query = "SELECT * FROM bookings";
$res = mysqli_query($con, $query);

if ($res) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr>";
    // Get field names
    $fields = mysqli_fetch_fields($res);
    foreach ($fields as $field) {
        echo "<th style='padding: 8px; background: #f0f0f0;'>{$field->name}</th>";
    }
    echo "</tr>";
    
    if (mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            echo "<tr>";
            foreach ($row as $value) {
                echo "<td style='padding: 8px;'>{$value}</td>";
            }
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='" . count($fields) . "'>No bookings found in database</td></tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . mysqli_error($con);
}
?>
