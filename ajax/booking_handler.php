<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Debug logging
$log_file = fopen("debug_log.txt", "a");
fwrite($log_file, "Request: " . date("Y-m-d H:i:s") . "\n");
fwrite($log_file, "POST: " . print_r($_POST, true) . "\n");
fwrite($log_file, "SESSION: " . print_r($_SESSION, true) . "\n");
fclose($log_file);

// Prevent any output before JSON
ob_start();
error_reporting(0); // Suppress warnings/errors in output
ini_set('display_errors', 0);

require_once('../tala-backend/db_config.php');

// Helper function for JSON response
function jsonResponse($status, $message, $data = null) {
    // Clear any previous output
    if (ob_get_length()) ob_clean();
    
    header('Content-Type: application/json');
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}

// Create Booking
if(isset($_POST['create_booking'])){
    // Check if user is logged in
    if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
        jsonResponse('error', 'Please Login First!');
    }

    $frm_data = filteration($_POST);
    
    // Validate dates
    if(empty($frm_data['check_in']) || empty($frm_data['check_out'])){
        jsonResponse('error', 'Invalid Dates!');
    }

    $check_in = new DateTime($frm_data['check_in']);
    $check_out = new DateTime($frm_data['check_out']);
    $today = new DateTime();
    $today->setTime(0, 0, 0);
    
    // Check if check-in is in the past
    if($check_in < $today){
        jsonResponse('error', 'Cannot book for a past date!');
    }
    
    // Check if check-out is after check-in
    if($check_out <= $check_in){
        jsonResponse('error', 'Check-out date must be after Check-in date!');
    }
    
    // Calculate total days
    $interval = $check_in->diff($check_out);
    $total_days = $interval->days;
    
    // Calculate total amount
    $total_people = $frm_data['adults'] + $frm_data['children'];
    $extra_charge = 200 * $total_people;
    $trans_amt = ($total_days * $frm_data['amenity_price']) + $extra_charge;
    
    // Get user details from session
    $user_id = $_SESSION['uId'];
    $user_name = $_SESSION['uName'];
    $user_email = $_SESSION['uEmail'];
    $user_phone = $_SESSION['uPhone'];
    
    // Insert booking
    $query = "INSERT INTO `bookings` (`user_id`, `user_name`, `user_email`, `user_phone`, 
              `amenity_type`, `amenity_price`, `amenity_image`, `check_in`, `check_out`, `adults`, `children`, 
              `total_days`, `trans_amt`, `special_requests`) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $values = [
        $user_id, 
        $user_name, 
        $user_email, 
        $user_phone,
        $frm_data['amenity_type'],
        $frm_data['amenity_price'],
        $frm_data['amenity_image'],
        $frm_data['check_in'],
        $frm_data['check_out'],
        $frm_data['adults'],
        $frm_data['children'],
        $total_days,
        $trans_amt,
        $frm_data['special_requests']
    ];
    
    $res = insert($query, $values, 'issssdsssiiids');
    
    if($res){
        // Get the last inserted booking ID
        $booking_id = mysqli_insert_id($GLOBALS['con']);
        
        // Prepare booking details to return
        $booking_details = [
            'booking_id' => $booking_id,
            'amenity_type' => $frm_data['amenity_type'],
            'amenity_price' => $frm_data['amenity_price'],
            'check_in' => $frm_data['check_in'],
            'check_out' => $frm_data['check_out'],
            'adults' => $frm_data['adults'],
            'children' => $frm_data['children'],
            'total_days' => $total_days,
            'trans_amt' => $trans_amt,
            'booking_status' => 'pending'
        ];
        
        jsonResponse('success', 'Booking Successful!', $booking_details);
    } else {
        jsonResponse('error', 'Booking Failed! Server Error.');
    }
}

// Get User Bookings
if(isset($_POST['get_user_bookings'])){
    // Debug logging for get_user_bookings
    $log_file = fopen("debug_log.txt", "a");
    fwrite($log_file, "get_user_bookings called at " . date("Y-m-d H:i:s") . "\n");
    fwrite($log_file, "Session login status: " . (isset($_SESSION['login']) ? ($_SESSION['login'] ? 'true' : 'false') : 'not set') . "\n");
    fwrite($log_file, "Session uId: " . (isset($_SESSION['uId']) ? $_SESSION['uId'] : 'not set') . "\n");
    
    // Start output buffering to prevent any stray output
    ob_start();
    
    if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
        fwrite($log_file, "ERROR: User not logged in!\n");
        fclose($log_file);
        ob_end_clean(); 
        jsonResponse('error', 'not_logged_in');
    }
    
    $user_id = $_SESSION['uId'];
    fwrite($log_file, "Fetching bookings for user_id: " . $user_id . "\n");
    
    $query = "SELECT * FROM `bookings` WHERE `user_id` = ? ORDER BY `datentime` DESC";
    $res = select($query, [$user_id], 'i');
    
    $bookings = [];
    if($res){
        while($row = mysqli_fetch_assoc($res)){
            $bookings[] = $row;
        }
        fwrite($log_file, "Found " . count($bookings) . " bookings\n");
    } else {
        fwrite($log_file, "Query failed or returned false\n");
    }
    fclose($log_file);
    
    ob_end_clean();
    
    jsonResponse('success', 'Bookings Fetched', $bookings);
}

// Cancel Booking
if(isset($_POST['cancel_booking'])){
    if(!isset($_SESSION['login']) || $_SESSION['login'] != true){
        jsonResponse('error', 'Please Login First!');
    }
    
    $frm_data = filteration($_POST);
    $user_id = $_SESSION['uId'];
    
    // Verify booking belongs to user
    $query = "SELECT * FROM `bookings` WHERE `booking_id` = ? AND `user_id` = ?";
    $res = select($query, [$frm_data['booking_id'], $user_id], 'ii');
    
    if(mysqli_num_rows($res) == 0){
        jsonResponse('error', 'Invalid Booking!');
    }

    $booking_data = mysqli_fetch_assoc($res);

    if($booking_data['booking_status'] != 'pending'){
        jsonResponse('error', 'Only pending bookings can be cancelled!');
    }
    
    // Update booking status to cancelled
    $query = "UPDATE `bookings` SET `booking_status` = 'cancelled' WHERE `booking_id` = ?";
    $res = update($query, [$frm_data['booking_id']], 'i');
    
    if($res){
        jsonResponse('success', 'Booking Cancelled!');
    } else {
        jsonResponse('error', 'Cancellation Failed!');
    }
}
?>
