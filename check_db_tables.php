<?php
    require('tala-backend/db_config.php');
    header('Content-Type: text/plain');

    echo "Database Tables:\n";
    $res = mysqli_query($con, "SHOW TABLES");
    while($row = mysqli_fetch_array($res)){
        echo "- " . $row[0] . "\n";
        $cols = mysqli_query($con, "DESCRIBE " . $row[0]);
        while($col = mysqli_fetch_assoc($cols)){
            echo "  - " . $col['Field'] . " (" . $col['Type'] . ")\n";
        }
    }
    echo "\nUsers:\n";
    $users = mysqli_query($con, "SELECT * FROM user_cred");
    while($user = mysqli_fetch_assoc($users)){
        print_r($user);
    }
?>
