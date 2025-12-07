<?php
session_start();
file_put_contents('test_ajax.log', date('Y-m-d H:i:s') . " - AJAX endpoint reached\n", FILE_APPEND);

if(isset($_POST['test'])){
    echo "SUCCESS";
} else {
    echo "NO_POST_DATA";
}
?>
