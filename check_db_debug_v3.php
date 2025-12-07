<?php
// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require('tala-backend/db_config.php');

echo "Checking user_cred for admin@gmail.com...\n";
$u_res = select("SELECT * FROM user_cred WHERE email = ?", ['admin@gmail.com'], 's');
if (mysqli_num_rows($u_res) > 0) {
    $u = mysqli_fetch_assoc($u_res);
    echo "Found in user_cred: ID=" . $u['id'] . ", Name=" . $u['name'] . "\n";
} else {
    echo "Not found in user_cred.\n";
}

echo "\nChecking admin_cred for admin@gmail.com...\n";
$a_res = select("SELECT * FROM admin_cred WHERE admin_name = ?", ['admin@gmail.com'], 's');
if (mysqli_num_rows($a_res) > 0) {
    $a = mysqli_fetch_assoc($a_res);
    echo "Found in admin_cred: ID=" . $a['sr_no'] . ", Name=" . $a['admin_name'] . ", Pass=" . $a['admin_pass'] . "\n";
} else {
    echo "Not found in admin_cred.\n";
    // List all admins
    echo "Listing all admins:\n";
    $all_admins = selectAll("admin_cred");
    while ($row = mysqli_fetch_assoc($all_admins)) {
        echo "Admin: " . $row['admin_name'] . " / " . $row['admin_pass'] . "\n";
    }
}
?>
