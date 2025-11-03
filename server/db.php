<?php

    $host = 'localhost';
    $user = 'root';
    $password = '';
    $database = 'jobseek';

    $conn = new mysqli($host, $user, $password, $database);

    if($conn->connect_error) {
        die("not connect with DB". $conn->connect_error);
    }

?>