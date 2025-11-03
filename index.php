<!DOCTYPE html>
<html lang="en">
<head>
    <title>JobSeek</title>
    
    <link rel="icon" href="./img/title_logo.png" type="image/x-icon" />
    <link rel="stylesheet" href="./script/bootstrap.css">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="./public/button.css">
    <link rel="stylesheet" href="./public/toast.css">

    <script src="./script/jquery.js"></script>

</head>
<body>
    <?php
        session_start();

        if(isset($_GET['login'])) {
            include("./client/login.php");
            echo "<script> document.title = 'JobSeek | Login' </script>";
        } 
        elseif(isset($_GET['register'])) {
            // echo "<link rel='stylesheet' href='./public/signup.css'>";
            include("./client/register.php");
            echo "<script> document.title = 'JobSeek | Register' </script>";
        }
        elseif(isset($_GET['hiring']) && $_SESSION['user']['role']=="company_recruiter") {
            include("./client/hiring.php");
            echo "<script> document.title = 'JobSeek | Hiring' </script>";
        }
        elseif(isset($_GET['hiring-form']) && $_SESSION['user']['role']=="company_recruiter") {
            include("./client/hiring-form.php");
            echo "<script> document.title = 'JobSeek | Hiring' </script>";
        }
        elseif(isset($_GET['hiring-update']) && $_SESSION['user']['role']=="company_recruiter" && isset($_SESSION['edit_hiring_id'])) {
            include("./client/hiring-update.php");
            echo "<script> document.title = 'JobSeek | Hiring-update' </script>";
        }
        elseif(isset($_GET['applicants'])) {
            include("./client/applicants.php");
            echo "<script> document.title = 'JobSeek | Applicants' </script>";
        }
        elseif(isset($_GET['profile']) && $_SESSION['user']['role']=="job_seeker") {
            include("./client/profile-jobseeker.php");
            echo "<script> document.title = 'JobSeek | Profile' </script>";
        }
        elseif(isset($_GET['profile']) && $_SESSION['user']['role']=="company_recruiter") {
            include("./client/profile-company.php");
            echo "<script> document.title = 'JobSeek | Profile' </script>";
        }
        elseif(isset($_GET['jobs'])) {
            include("./client/jobs.php");
            echo "<script> document.title = 'JobSeek | Jobs' </script>";
        }
        elseif(isset($_GET['apply'])) {
            include("./client/apply.php");
            echo "<script> document.title = 'JobSeek | Apply' </script>";
        }
        elseif(isset($_GET['apply-status'])) {
            include("./client/apply_status.php");
            echo "<script> document.title = 'JobSeek | Apply Status' </script>";
        }
        elseif(isset($_GET['company_job'])) {
            include("./client/company_job.php");
            echo "<script> document.title = 'JobSeek | Company's Jobs' </script>";
        }
        elseif(isset($_GET['company'])) {
            include("./client/all_company.php");
            echo "<script> document.title = 'JobSeek | Companies' </script>";
        }
        else {
            include("./client/home.php");
            echo "<script> document.title = 'JobSeek' </script>";
            // print_r($_SESSION);
        }



    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>