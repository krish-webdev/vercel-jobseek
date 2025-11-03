<?php
session_start();

if (isset($_POST['otp_verify'])) {
    $enterotp = $_POST['enterotp'];
    $okotp = $_SESSION['okotp']; // get stored OTP

    if ($enterotp == $okotp) {
        $_SESSION['verify'] = true;
        unset($_SESSION['okotp']);
    } else {
        $_SESSION['verify'] = false;
    }

    header("Location: register_server.php");
    exit();
}
?>
