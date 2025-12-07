<?php 

    // Frontend Purpose Data
    define('SITE_URL','http://127.0.0.1/tala/');
    define('ABOUT_IMG_PATH',SITE_URL.'images/about/');
    define('CAROUSEL_IMG_PATH',SITE_URL.'images/carousel/');
    define('FACILITIES_IMG_PATH',SITE_URL.'images/facilities/');
    define('ROOMS_IMG_PATH',SITE_URL.'images/rooms/');
    define('USERS_IMG_PATH',SITE_URL.'images/users/');


    // Backend Upload Process Needs this data
    define('UPLOAD_IMAGE_PATH',$_SERVER['DOCUMENT_ROOT'].'/tala/images/');
    define('ABOUT_FOLDER','about/');
    define('CAROUSEL_FOLDER','carousel/');
    define('FACILITIES_FOLDER','facilities/');
    define('ROOMS_FOLDER','rooms/');
    define('USERS_FOLDER','users/');
    define('AMENITIES_FOLDER','amenities/');
    define('AMENITIES_IMG_PATH',SITE_URL.'images/amenities/');

    function adminLogin(){
        session_start();
        if(!(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin']==true)){
            // Check if this is an AJAX request
            if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest'){
                // For AJAX requests, return JSON error
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Not authenticated']);
                exit;
            } else {
                // For regular requests, redirect to login page
                echo"<script>
                    window.location.href='login.php';
                </script>";
                exit;
            }
        }
    }

    function redirect($url){
        echo"<script>
            window.location.href='$url';
        </script>";
        exit;
    }

    function alert($type,$msg){
        $bs_class = ($type == "success") ? "alert-success" : "alert-danger";
        echo <<<alert
            <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert">
                <strong class="me-3">$msg</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        alert;
    }
    function uploadImage($file, $folder){
        $valid_mime = ['image/jpeg', 'image/png', 'image/webp'];
        $img_mime = $file['type'];
        
        if(!in_array($img_mime, $valid_mime)){
            return 'inv_img';
        }
        else if($file['size'] > 10485760){ // 10MB max
            return 'inv_size';
        }
        else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $rename = 'IMG_'.time().'.'.$ext;
            $img_path = UPLOAD_IMAGE_PATH.$folder.$rename;
            
            if(move_uploaded_file($file['tmp_name'], $img_path)){
                return $rename;
            }
            else {
                return 'upd_failed';
            }
        }
    }

    function deleteImage($img, $folder){
        $img_path = UPLOAD_IMAGE_PATH.$folder.$img;
        if(file_exists($img_path) && is_file($img_path)){
            return unlink($img_path);
        }
        return true; // Return true if file doesn't exist (already deleted)
    }

?>
