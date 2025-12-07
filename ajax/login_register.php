<?php 
    ob_start();
    require_once('../tala-backend/db_config.php');

    session_start();

    // Helper function for JSON response
    function jsonResponse($status, $message, $data = null) {
        if (ob_get_length()) ob_clean();
        header('Content-Type: application/json');
        echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
        exit;
    }

    if(isset($_POST['register']))
    {
        $data = filteration($_POST);

        // Match password and confirm password
        if($data['pass'] != $data['cpass']){
            jsonResponse('error', 'Password Mismatch!');
        }

        // Check user exists (Email or Phone)
        $u_exist = select("SELECT * FROM `user_cred` WHERE `email` = ? OR `phonenum` = ? LIMIT 1",
            [$data['email'],$data['phonenum']],"ss");

        if(mysqli_num_rows($u_exist)!=0){
            $u_fetch = mysqli_fetch_assoc($u_exist);
            if($u_fetch['email'] == $data['email']){
                jsonResponse('error', 'Email Already Registered!');
            }
            else{
                jsonResponse('error', 'Phone Number Already Registered!');
            }
        }

        // Insert new user
        $enc_pass = password_hash($data['pass'],PASSWORD_BCRYPT);

        $query = "INSERT INTO user_cred (name, email, address, phonenum, pincode, dob, profile, password, is_verified, status) VALUES (?,?,?,?,?,?,?,?,?,?)";

        // Default is_verified=1, status=1
        $values = [$data['name'],$data['email'],$data['address'],$data['phonenum'],$data['pincode'],$data['dob'],$data['profile'],$enc_pass, 1, 1];

        if(insert($query,$values,'ssssssssii')){
            jsonResponse('success', 'Registration Successful!');
        }
        else{
            jsonResponse('error', 'Registration Failed! Server Error.');
        }
    }

    if(isset($_POST['login']))
    {
        $data = filteration($_POST);
        
        $u_exist = select("SELECT * FROM `user_cred` WHERE `email`=? OR `phonenum`=? LIMIT 1",
            [$data['email_or_mobile'],$data['email_or_mobile']],"ss");

        if(mysqli_num_rows($u_exist)==0){
            // Check for Admin - first find by username/email
            $query = "SELECT * FROM `admin_cred` WHERE `admin_name`=?";
            $values = [$data['email_or_mobile']];
            
            $res = select($query,$values,"s");
            if(mysqli_num_rows($res)==1){
                $row = mysqli_fetch_assoc($res);
                $stored_pass = $row['admin_pass'];
                $input_pass = $data['password'];
                
                // Check password - support both hashed and plain text
                $pass_valid = false;
                if(password_verify($input_pass, $stored_pass)) {
                    $pass_valid = true;
                } elseif($input_pass === $stored_pass) {
                    $pass_valid = true;
                }
                
                if($pass_valid) {
                    $_SESSION['adminLogin'] = true;
                    $_SESSION['adminId'] = $row['sr_no'];
                    $_SESSION['adminName'] = $row['admin_name'];
                    jsonResponse('success', 'Admin Login Successful', ['role' => 'admin']);
                } else {
                    jsonResponse('error', 'Invalid Password!');
                }
            }
            else{
                jsonResponse('error', 'Invalid Email or Mobile Number!');
            }
        }
        else{
            $u_fetch = mysqli_fetch_assoc($u_exist);
            if($u_fetch['is_verified']==0){
                 jsonResponse('error', 'Email is not verified!');
            }
            else if($u_fetch['status']==0){
                jsonResponse('error', 'Account Suspended! Please contact Admin.');
            }
            else{
                if(!password_verify($data['password'],$u_fetch['password'])){
                    jsonResponse('error', 'Incorrect Password!');
                }
                else{
                    // session_regenerate_id(true);
                    $_SESSION['login'] = true;
                    $_SESSION['uId'] = $u_fetch['id'];
                    $_SESSION['uName'] = $u_fetch['name'];
                    $_SESSION['uEmail'] = $u_fetch['email'];
                    $_SESSION['uPic'] = $u_fetch['profile'];
                    $_SESSION['uPhone'] = $u_fetch['phonenum'];
                    jsonResponse('success', 'User Login Successful', ['role' => 'user']);
                }
            }
        }
    }

    if(isset($_POST['admin_login']))
    {
        $data = filteration($_POST);
        
        // First find admin by username/email
        $query = "SELECT * FROM `admin_cred` WHERE `admin_name`=?";
        $values = [$data['email_or_mobile']];
        
        $res = select($query,$values,"s");
        if(mysqli_num_rows($res)==1){
            $row = mysqli_fetch_assoc($res);
            $stored_pass = $row['admin_pass'];
            $input_pass = $data['password'];
            
            // Check password - support both hashed and plain text
            $pass_valid = false;
            if(password_verify($input_pass, $stored_pass)) {
                $pass_valid = true;
            } elseif($input_pass === $stored_pass) {
                $pass_valid = true;
            }
            
            if($pass_valid) {
                $_SESSION['adminLogin'] = true;
                $_SESSION['adminId'] = $row['sr_no'];
                $_SESSION['adminName'] = $row['admin_name'];
                jsonResponse('success', 'Admin Login Successful', ['role' => 'admin']);
            } else {
                jsonResponse('error', 'Invalid Password!');
            }
        }
        else{
            jsonResponse('error', 'Admin account not found!');
        }
    }

