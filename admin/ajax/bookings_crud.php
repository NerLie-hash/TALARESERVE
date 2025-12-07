<?php
require('../inc/essentials.php');
require('../../tala-backend/db_config.php');
adminLogin();

// Get All Bookings
if(isset($_POST['get_all_bookings'])){
    $query = "SELECT * FROM `bookings` ORDER BY `datentime` DESC";
    $res = mysqli_query($con, $query);
    
    $bookings = [];
    while($row = mysqli_fetch_assoc($res)){
        $bookings[] = $row;
    }
    
    echo json_encode($bookings);
    exit;
}

// Update Booking Status
if(isset($_POST['update_booking_status'])){
    $frm_data = filteration($_POST);
    
    $query = "UPDATE `bookings` SET `booking_status` = ? WHERE `booking_id` = ?";
    $values = [$frm_data['status'], $frm_data['booking_id']];
    
    $res = update($query, $values, 'si');
    
    if($res){
        echo 'success';
    } else {
        echo 'failed';
    }
    exit;
}

// Delete Booking
if(isset($_POST['delete_booking'])){
    $frm_data = filteration($_POST);
    
    $query = "DELETE FROM `bookings` WHERE `booking_id` = ?";
    $res = delete($query, [$frm_data['booking_id']], 'i');
    
    if($res){
        echo 'success';
    } else {
        echo 'failed';
    }
    exit;
}
?>
