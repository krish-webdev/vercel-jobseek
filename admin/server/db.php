<?php

    $host="localhost";
    $username="root";
    $password="";
    $database="jobseek";

    $conn = new mysqli($host, $username, $password, $database);

    if($conn->connect_error) {
        die("not connect with DB". $conn->connect_error);
    }

?>