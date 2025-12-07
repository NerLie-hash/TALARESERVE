<?php 
    require('../tala-backend/db_config.php');
    session_start();

    if(!(isset($_SESSION['login']) && $_SESSION['login']==true)){
        redirect('index.php');
    }

    $uId = $_SESSION['uId'];

    $query = "SELECT * FROM `bookings` WHERE `user_id`=? ORDER BY `booking_id` DESC";
    $res = select($query,[$uId],'i');

    while($row = mysqli_fetch_assoc($res)){
        $date = date('d-m-Y',strtotime($row['datentime']));
        $checkin = date('d-m-Y',strtotime($row['check_in']));
        $checkout = date('d-m-Y',strtotime($row['check_out']));
        
        $status_bg = "";
        $btn = "";

        if($row['booking_status']=='pending'){
            $status_bg = "bg-warning text-dark";
        }
        else if($row['booking_status']=='confirmed'){
            $status_bg = "bg-success text-white";
        }
        else if($row['booking_status']=='cancelled'){
            $status_bg = "bg-danger text-white";
        }
        else{
            $status_bg = "bg-primary text-white";
        }

        echo<<<data
            <tr>
                <td>$row[amenity_type]</td>
                <td>$checkin</td>
                <td>$checkout</td>
                <td>₱$row[trans_amt]</td>
                <td>
                    <span class="badge rounded-pill $status_bg">$row[booking_status]</span>
                </td>
                <td>$date</td>
            </tr>
        data;
    }
?>
