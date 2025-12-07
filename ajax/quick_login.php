<!DOCTYPE html>
<html>
<head>
    <title>Quick Login Test</title>
</head>
<body>
    <h2>Quick Login for Testing</h2>
    <form method="POST" action="">
        <p>
            <label>User ID to login as:</label><br>
            <select name="user_id">
                <option value="1">User 1 - alz (3 bookings)</option>
                <option value="6" selected>User 6 - jerdey (10 bookings)</option>
                <option value="7">User 7 - Test User (2 bookings)</option>
            </select>
        </p>
        <button type="submit" name="quick_login">Login</button>
    </form>

    <?php
    session_start();
    
    if(isset($_POST['quick_login'])){
        $user_id = (int)$_POST['user_id'];
        
        require('../tala-backend/db_config.php');
        
        $query = "SELECT * FROM `user_cred` WHERE `id` = ?";
        $res = select($query, [$user_id], 'i');
        $user = mysqli_fetch_assoc($res);
        
        if($user){
            $_SESSION['login'] = true;
            $_SESSION['uId'] = $user['id'];
            $_SESSION['uName'] = $user['name'];
            $_SESSION['uEmail'] = $user['email'];
            
            echo "<p style='color: green;'>Logged in as: " . $user['name'] . " (ID: " . $user['id'] . ")</p>";
            echo "<p><a href='../index.php'>Go to Main Page</a></p>";
            echo "<p><a href='?logout=1'>Logout</a></p>";
        } else {
            echo "<p style='color: red;'>User not found!</p>";
        }
    }
    
    if(isset($_GET['logout'])){
        session_destroy();
        header("Location: quick_login.php");
        exit;
    }
    
    if(isset($_SESSION['login']) && $_SESSION['login'] == true){
        echo "<hr>";
        echo "<p>Currently logged in as: <strong>" . $_SESSION['uName'] . "</strong> (ID: " . $_SESSION['uId'] . ")</p>";
        echo "<p><a href='../index.php'>Go to Main Page</a></p>";
        echo "<p><a href='?logout=1'>Logout</a></p>";
    }
    ?>
</body>
</html>
