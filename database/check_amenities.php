<?php
require('../tala-backend/db_config.php');

echo "<h2>Amenities in Database</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Icon</th><th>Image</th></tr>";

$result = mysqli_query($con, "SELECT * FROM amenities ORDER BY id");
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $img_path = "/tala/img/photos/" . $row['icon'];
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>₱{$row['price']}</td>";
        echo "<td>{$row['icon']}</td>";
        echo "<td><img src='{$img_path}' width='100'></td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='5'>No amenities found</td></tr>";
}
echo "</table>";

echo "<br><strong>Total: " . mysqli_num_rows($result) . " amenities</strong>";
?>
