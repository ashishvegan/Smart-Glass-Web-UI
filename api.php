<?php
include "config.php"; // DB connection

// Check if all required GET parameters are present
if(isset($_GET['package'], $_GET['title'], $_GET['text'])) {

    $hash_id = md5(microtime());
    $package   = $conn->real_escape_string($_GET['package']);
    $app_title = $conn->real_escape_string($_GET['title']);
    $app_text  = $conn->real_escape_string($_GET['text']);
    $time      = date('h:i a');
    $date      = date('d-m-Y');

    // Insert into data table
    $sql = "INSERT INTO data (hash_id, app_name, app_title, app_text, time, date) 
            VALUES ('$hash_id', '$package', '$app_title', '$app_text', '$time', '$date')";

    if($conn->query($sql)) {
        echo "Saved!";
    } else {
        echo "Error";
    }

} else {
    echo "Error"; // Missing parameters
}
?>
