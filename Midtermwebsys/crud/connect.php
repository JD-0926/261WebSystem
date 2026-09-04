<?php
$conn = mysqli_connect("localhost", "root", "", "jpcs");
    
    if (!$conn) {
        die("connection failed: " . mysqli_connect_error());
    }else{
        echo "connected successfully";
        }
?>