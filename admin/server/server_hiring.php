<?php
require("./db.php");
session_start();

if (isset($_POST['save-hiring'])) {
    $hiring_id = $_POST['hiring_id'];
    $job_title = $_POST['job_title'];
    $company_name = $_POST['company_name'];
    $job_category = $_POST['job_category'];
    $job_role = $_POST['job_role'];
    $salary = $_POST['salary'];
    $experience = $_POST['experience'];
    $job_type = $_POST['job_type'];
    $city = $_POST['city'];
    $date = $_POST['date'];
    
    $query = "UPDATE hiring SET job_title = '$job_title', company_name = '$company_name', job_category = '$job_category', job_role = '$job_role', salary = '$salary', experience = '$experience', job_type = '$job_type', city = '$city', date = '$date' WHERE hiring_id = '$hiring_id'";
    $result = $conn->query($query);

    if($result) {
        $_SESSION["toast"] = ["message" => "Hi , Hiring post successfully updated!", "type" => "success"];
        header("location: ../dist/hiring.php");
        exit();
    }
} 

elseif (isset($_POST['delete-btn'])) {
    $hiring_id = $_POST['delete-btn'];
    $query = "delete from hiring where hiring_id=$hiring_id";
    $result = $conn->query($query);

    if($result) {
        $_SESSION["toast"] = ["message" => "Hi , Hiring post successfully deleted!", "type" => "success"];
        header("location: ../dist/hiring.php");
        exit();
    }

}

elseif (isset($_POST['delete-apply-btn'])) {
    $apply_id = $_POST['delete-apply-btn'];
    $query = "delete from apply where apply_id=$apply_id";
    $result = $conn->query($query);

    if($result) {
        $_SESSION["toast"] = ["message" => "Hi , Apply request successfully deleted!", "type" => "success"];
        header("location: ../dist/apply.php");
        exit();
    }
}

elseif (isset($_POST['delete-company-btn'])) {
    $user_id = $_POST['delete-company-btn'];
    $query = "delete from users where user_id=$user_id";
    $result = $conn->query($query);

    if($result) {
        $_SESSION["toast"] = ["message" => "Hi , Account Deleted successfully!", "type" => "success"];
        header("location: ../dist/company_account.php");
        exit();
    }

}

elseif (isset($_POST['delete-jobseeker-btn'])) {
    $user_id = $_POST['delete-jobseeker-btn'];
    $query = "delete from users where user_id=$user_id";
    $result = $conn->query($query);

    if($result) {
        $_SESSION["toast"] = ["message" => "Hi , Account Deleted successfully!", "type" => "success"];
        header("location: ../dist/job_seek_account.php");
        exit();
    }

}


?>