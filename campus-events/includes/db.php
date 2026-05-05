<?php
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db = 'campus_events';

    $conn = mysqli_connect($host,$user,$pass,$db);

    if($conn->connect_error){
        die("Connection Failed: ".$conn->connect_errno);
    }
?>