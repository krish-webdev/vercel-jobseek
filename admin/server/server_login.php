<?php
session_start();
require("db.php");

if (isset($_POST['login-btn'])) {

    $admin_email = $_POST['admin_email'];
    $admin_name = '';
    $admin_password = $_POST['admin_password'];
    $admin_remember = (isset($_POST['admin_remember'])) ? $_POST['admin_remember'] : '0';


    $query = "select * from admin where email='$admin_email' AND password='$admin_password'";
    $result = $conn->query($query);

    if($result->num_rows == 1) {

        if($admin_remember=='1') {
            setcookie('admin_email', $admin_email, time() + (86400 * 30), "/");
            setcookie('admin_password', $admin_password, time() + (86400 * 30), "/");
        }
        
        //find admin name
        $query = "select * from admin where email='$admin_email' AND password='$admin_password'";
        $result = $conn->query($query);

        foreach($result as $row) {
            $admin_name = $row['name'];
        }

        $_SESSION['admin'] = [
            'admin_name' => $admin_name,
            'admin_email' => $admin_email
        ];
        header("location: ../dist/dashboard.php");
        exit();
    } else {
        echo "not ok";
        $_SESSION['error'] = 1;
        header("location: ../");
        exit();
    }
} 

elseif (isset($_POST['logout-btn'])) {
    session_unset();
    session_destroy();
    header("location: ../");
    exit();
}

elseif (isset($_POST['new-admin-btn'])) {
    $admin_name = $_POST['admin_name'];
    $admin_email = $_POST['admin_email'];
    $admin_password = $_POST['admin_password'];

    $query = $conn->prepare("insert into `admin` (`name`, `email`, `password`) values ('$admin_name', '$admin_email', '$admin_password') ");
    $result = $query->execute();

    if ($result) {
        $_SESSION["toast"] = ["message" => "Hi ,New ADMIN Account created successfully!", "type" => "success"];
        header("location: ../dist/dashboard.php");
        exit();
    }

}

?>