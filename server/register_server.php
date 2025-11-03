<?php
require './mailer.php';
require './db.php';
session_start();

if (isset($_POST['submitBtn'])) {
    $email = $_POST['email'];
    $otp = rand(100000, 999999);

    $role = $_POST['role'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];
    if ($role == "job_seeker") {
        $user_name = $_POST['user_name'];
        $gender = $_POST['gender'];
        $city = $_POST['city'];
        $company_category = "-";
        $_SESSION["temp"] = ["user_name" => $user_name, "email" => $email, "role" => $role, "mobile" => $mobile, "password" => $password, "gender" => $gender, "city" => $city, "company_category" => "-"];
    } elseif ($role == "company_recruiter") {
        $user_name = $_POST['company_name'];
        $company_category = $_POST['company_category'];
        $gender = "-";
        $city = "-";
        $_SESSION["temp"] = ["user_name" => $user_name, "email" => $email, "role" => $role, "mobile" => $mobile, "password" => $password, "gender" => "-", "city" => "-", "company_category" => $company_category];
    }



    // Save OTP and email in session
    $_SESSION['okotp'] = $otp;
    $_SESSION['email'] = $email;

    sendOtpEmail($email, $otp);

    include("../client/otp_form.php");
} elseif (isset($_POST['resend_otp'])) {
    // echo "resend otp";
    $email = $_SESSION['email'];
    $otp = rand(100000, 999999);
    $_SESSION['okotp'] = $otp;
    sendOtpEmail($email, $otp);

    include("../client/otp_form.php");
} elseif (isset($_SESSION['verify']) && $_SESSION['verify'] === true) {
    // echo "<h2>✅ OTP verified successfully!</h2>";

    if (isset($_SESSION['temp'])) {
        $user_name = $_SESSION['temp']['user_name'];
        $gender = $_SESSION['temp']['gender'];
        $email = $_SESSION['temp']['email'];
        $mobile = $_SESSION['temp']['mobile'];
        $city = $_SESSION['temp']['city'];
        $password = $_SESSION['temp']['password'];
        $company_category = $_SESSION['temp']['company_category'];
        $role = $_SESSION['temp']['role'];

        if ($role == "job_seeker") {

            $query = $conn->prepare("insert into `users` (`user_name`,`gender`,`email`,`mobile`,`city`,`password`,`company_category`,`role`) values ('$user_name','$gender','$email','$mobile','$city','$password','$company_category','$role') ");

            $result = $query->execute();

            if ($result) {
                $_SESSION["user"] = ["user_name" => $user_name, "email" => $email, "role" => $role, "user_id" => $query->insert_id];
                $user_id = $_SESSION['user']['user_id'];
                $user_name = $_SESSION['user']['user_name'];
                $query = $conn->prepare("insert into `job_seeker` (`user_id`, `user_name`) values ('$user_id','$user_name')");
                $result = $query->execute();
                sendRegistrationEmail_jobseeker($email, $user_name);
                unset($_SESSION['verify']);
                unset($_SESSION['temp']);

                echo <<<HTML
                    <style>
                            @import url('https://fonts.cdnfonts.com/css/satoshi');
                            * {
                                font-family: 'Satoshi', sans-serif;
                            }
                    </style>
                    <div style="text-align:center; padding: 50px;">
                        <img src="../img/logo.svg" alt="JobSeek Logo" style="height: 40px; margin-bottom: 20px;">
                        <h2 style="color:green;">✅ OTP verified successfully!</h2>
                        <p>Redirecting you to the homepage in <strong>3 seconds...</strong></p>
                    </div>
                    <script>
                        setTimeout(function() {
                            window.location.href = '../';
                        }, 3000);
                    </script>
                HTML;

                exit();
            } else {
                echo "user registration error";
            }
        } elseif ($role == "company_recruiter") {

            $query = $conn->prepare("insert into `users` (`user_name`,`company_category`,`email`,`mobile`,`password`,`gender`,`city`,`role`) values ('$user_name','$company_category','$email','$mobile','$password','$gender','$city','$role') ");
            $result = $query->execute();

            if ($result) {

                $_SESSION["user"] = ["user_name" => $user_name, "email" => $email, "role" => $role, "user_id" => $query->insert_id];
                sendRegistrationEmail_company($email, $user_name);
                unset($_SESSION['verify']);
                unset($_SESSION['temp']);
                echo <<<HTML
                    <style>
                            @import url('https://fonts.cdnfonts.com/css/satoshi');
                            * {
                                font-family: 'Satoshi', sans-serif;
                            }
                    </style>
                    <div style="text-align:center; padding: 50px;">
                        <img src="../img/logo.svg" alt="JobSeek Logo" style="height: 40px; margin-bottom: 20px;">
                        <h2 style="color:green;">✅ OTP verified successfully!</h2>
                        <p>Redirecting you to the homepage in <strong>3 seconds...</strong></p>
                    </div>
                    <script>
                        setTimeout(function() {
                            window.location.href = '../';
                        }, 3000);
                    </script>
                HTML;
                exit();
            } else {
                echo "user registration error";
            }
        }
    }
} elseif (isset($_SESSION['verify']) && $_SESSION['verify'] === false) {
    // echo "<h2>❌ OTP verification failed. Try again.</h2>";
    include("../client/otp_form.php");
}
