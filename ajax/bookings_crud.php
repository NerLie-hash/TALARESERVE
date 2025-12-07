<?php
require('../tala-backend/db_config.php');

// Get all bookings
if(isset($_POST['get_all_bookings'])) {
    $query = "SELECT 
        b.booking_id,
        b.user_id,
        b.amenity_type,
        b.check_in,
        b.check_out,
        b.total_days,
        b.trans_amt,
        b.booking_status,
        b.datentime,
        u.name as user_name,
        u.email as user_email,
        u.phonenum as user_phone
    FROM bookings b
    INNER JOIN user_cred u ON b.user_id = u.id
    ORDER BY b.datentime DESC";
    
    $result = mysqli_query($con, $query);
    
    if($result) {
        $bookings = [];
        while($row = mysqli_fetch_assoc($result)) {
            $bookings[] = $row;
        }
        echo json_encode($bookings);
    } else {
        echo json_encode([]);
    }
    exit;
}

// Update booking status
if(isset($_POST['update_booking_status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];
    
    $query = "UPDATE bookings SET booking_status = ? WHERE booking_id = ?";
    $result = update($query, [$status, $booking_id], 'si');
    
    if($result) {
        echo 'success';
    } else {
        echo 'error';
    }
    exit;
}

// Delete booking
if(isset($_POST['delete_booking'])) {
    $booking_id = $_POST['booking_id'];
    
    $query = "DELETE FROM bookings WHERE booking_id = ?";
    $result = delete($query, [$booking_id], 'i');
    
    if($result) {
        echo 'success';
    } else {
        echo 'error';
    }
    exit;
}
?>
