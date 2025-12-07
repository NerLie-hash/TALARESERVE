<?php
$file = fopen("test_log.txt", "w");
if($file){
    fwrite($file, "Test log success");
    fclose($file);
    echo "Success";
} else {
    echo "Failed to open file";
}
?>
