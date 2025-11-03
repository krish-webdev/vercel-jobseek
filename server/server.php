<?php
session_start();
include("./db.php");
require 'mailer.php';

if (isset($_POST['submitBtn'])) {
    $role = $_POST['role'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = $_POST['password'];

    $profile_logo = '0';
    $photo_name = $_FILES['img']['name'];
    if ($_FILES['img']['error'] == 0) {
        $source = $_FILES['img']['tmp_name'];
        $dest = '../upload/' . $photo_name;
        $res = move_uploaded_file($source, $dest);
        if ($res) {
            echo "image uploaded";
            $profile_logo = "http://localhost/jobseek/server/" . $dest;
        } else {
            echo "error";
        }
    }

    if ($role == "job_seeker") {
        $user_name = $_POST['user_name'];
        $gender = $_POST['gender'];
        $city = $_POST['city'];

        $company_category = "-";

        $result = 0;

        $query = $conn->prepare("insert into `users` (`user_name`,`gender`,`email`,`mobile`,`city`,`password`,`company_category`,`role`,`profile_img`) values ('$user_name','$gender','$email','$mobile','$city','$password','$company_category','$role','$profile_logo') ");
        $result = $query->execute();

        if ($result) {

            $_SESSION["user"] = ["user_name" => $user_name, "email" => $email, "role" => $role, "profile_img" => $profile_img,  "user_id" => $query->insert_id];
            $user_id = $_SESSION['user']['user_id'];
            $user_name = $_SESSION['user']['user_name'];
            $query = $conn->prepare("insert into `job_seeker` (`user_id`, `user_name`) values ('$user_id','$user_name')");
            $result = $query->execute();
            $_SESSION["toast"] = ["message" => "Hi $user_name, Registration successfully done!", "type" => "success"];
            header("location: ../");
            exit();
        } else {
            // echo "user registration error";
        }
    } elseif ($role == "company_recruiter") {
        $user_name = $_POST['company_name'];
        $company_category = $_POST['company_category'];

        $gender = "-";
        $city = "-";

        $query = $conn->prepare("insert into `users` (`user_name`,`company_category`,`email`,`mobile`,`password`,`gender`,`city`,`role`,`profile_img`) values ('$user_name','$company_category','$email','$mobile','$password','$gender','$city','$role','$profile_img') ");
        $result = $query->execute();

        if ($result) {

            $_SESSION["user"] = ["user_name" => $user_name, "email" => $email, "role" => $role, "profile_img" => $profile_img, "user_id" => $query->insert_id];
            $_SESSION["toast"] = ["message" => "Hi $user_name, Registration successfully done!", "type" => "success"];
            header("location: ../");
            exit();
        } else {
            echo "user registration error";
        }
    }
} elseif (isset($_POST['loginBtn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "select * from users where email='$email' AND password='$password'";
    $result = $conn->query($query);

    if ($result->num_rows == 1) {

        foreach ($result as $row) {
            $user_name = $row['user_name'];
            $email = $row['email'];
            $role = $row['role'];
            $user_id = $row['user_id'];
            $profile_img = $row['profile_img'];
        }

        if (isset($_POST['remember']) && $_POST['remember'] == 1) {
            setcookie("email", $email, time() + 86400 * 30, "/");
            setcookie("password", $password, time() + 86400 * 30, "/");
        } else {
            setcookie("email", "", time() - 3600, "/");
            setcookie("password", "", time() - 3600, "/");
        }


        $_SESSION["user"] = ["user_name" => $user_name, "email" => $email, "role" => $role, "profile_img" => $profile_img, "user_id" => $user_id];
        $_SESSION["toast"] = ["message" => "Hi $user_name, Login successfully done!", "type" => "success"];
        header("location: ../");
        exit();
    } else {
        header("location: ../?login=true&error=invalid");
        exit();
    }
} elseif (isset($_GET['logout'])) {

    unset($_SESSION['user']);
    $_SESSION["toast"] = ["message" => "successfully logout from account.", "type" => "success"];
    header("location: ../");
    exit();
} elseif (isset($_GET['delete_account'])) {
    $user_id = $_SESSION['user']['user_id'];

    $query = "delete from users where user_id=$user_id";
    $result = $conn->query($query);

    if ($result) {
        $query = "delete from job_seeker where user_id=$user_id";
        $result = $conn->query($query);
        unset($_SESSION['user']);

        $_SESSION["toast"] = ["message" => "Hi $user_name, Account deleted successfully!", "type" => "success"];
        header("location: ../");
        exit();
    } else {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Account not delete, try again later.", "type" => "error"];
        header("Location: ../?profile=true&id=$user_id");
        exit();
    }
} elseif (isset($_POST['editProfile'])) {
    $user_id = $_POST['user_id'];
    $user_name = $_POST['user_name'];
    $city = $_POST['city'];
    $gender = $_POST['gender'];
    $birth_date = $_POST['birth_date'];
    $password = $_POST['password'];

    if (empty($password)) {
        $query = "update users set user_name='$user_name', city='$city', gender='$gender', birth_date='$birth_date' where user_id='$user_id' ";
        $result = $conn->query($query);
    } else {
        $query = "update users set user_name='$user_name', password='$password', city='$city', gender='$gender', birth_date='$birth_date' where user_id='$user_id' ";
        $result = $conn->query($query);
    }

    $qurey_session = "select * from users where user_id=$user_id";
    $result_session = $conn->query($qurey_session);
    foreach ($result_session as $row) {
        $role = $row['role'];
        $email = $row['email'];
    }

    if ($result) {
        $_SESSION["user_name"] = $user_name;
        $_SESSION["email"] = $email;
        $_SESSION["role"] = $role;
        $_SESSION["user_id"] = $user_id;

        $_SESSION["toast"] = ["message" => "Hi $user_name, Profile updated successfully!", "type" => "success"];
        header("location: ../?profile=true&id=$user_id");
        exit();
    } else {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Profile not updated successfully!", "type" => "error"];
        header("Location: ../?profile=true&id=$user_id");
        exit();
    }
} elseif (isset($_POST['editBirthDate'])) {
    $user_id = $_POST['user_id'];
    $birth_date = $_POST['birth_date'];
    $user_name = $_SESSION['user']['user_name'];

    $query = "update users set birth_date='$birth_date' where user_id='$user_id' ";
    $result = $conn->query($query);

    if ($result) {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Birth date updated successfully!", "type" => "success"];
        header("location: ../?profile=true&id=$user_id");
        exit();
    } else {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Birth date not updated successfully!", "type" => "error"];
        header("Location: ../?profile=true&id=$user_id");
        exit();
    }
} elseif (isset($_POST['editEducation'])) {
    $user_id = $_POST['user_id'];
    $bachelor_degree = $_POST['bachelor_degree'];
    $bachelor_degree_college = $_POST['bachelor_degree_college'];
    $bachelor_degree_percentage = $_POST['bachelor_degree_percentage'];
    $bachelor_degree_year = $_POST['bachelor_degree_year'];
    $master_degree = $_POST['master_degree'];
    $master_degree_college = $_POST['master_degree_college'];
    $master_degree_percentage = $_POST['master_degree_percentage'];
    $master_degree_year = $_POST['master_degree_year'];

    $user_name = $_SESSION['user']['user_name'];

    $query = "update job_seeker set bachelor_degree='$bachelor_degree', bachelor_degree_college='$bachelor_degree_college', bachelor_degree_percentage='$bachelor_degree_percentage', bachelor_degree_year='$bachelor_degree_year', master_degree='$master_degree', master_degree_college='$master_degree_college', master_degree_percentage='$master_degree_percentage', master_degree_year='$master_degree_year' where user_id='$user_id' ";
    $result = $conn->query($query);
    if ($result) {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Education updated successfully!", "type" => "success"];
        header("location: ../?profile=true&id=$user_id");
        exit();
    } else {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Education not updated successfully!", "type" => "error"];
        header("Location: ../?profile=true&id=$user_id");
        exit();
    }
} elseif (isset($_POST['editKeySkill'])) {
    $user_id = $_POST['user_id'];
    $skill1 = $_POST['skill1'];
    $skill2 = $_POST['skill2'];
    $skill3 = $_POST['skill3'];
    $skill4 = $_POST['skill4'];
    $skill5 = $_POST['skill5'];

    $user_name = $_SESSION['user']['user_name'];

    $query = "update job_seeker set skill1='$skill1', skill2='$skill2', skill3='$skill3', skill4='$skill4', skill5='$skill5' where user_id='$user_id' ";
    $result = $conn->query($query);

    if ($result) {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Key skill updated successfully!", "type" => "success"];
        header("location: ../?profile=true&id=$user_id");
        exit();
    } else {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Key skill not updated successfully!", "type" => "error"];
        header("Location: ../?profile=true&id=$user_id");
        exit();
    }
} elseif (isset($_POST['editLanguage'])) {
    $user_id = $_POST['user_id'];
    $language1 = $_POST['language1'];
    $language2 = $_POST['language2'];
    $language3 = $_POST['language3'];
    $language1_know = $_POST['language1_know'];
    $language2_know = $_POST['language2_know'];
    $language3_know = $_POST['language3_know'];

    $user_name = $_SESSION['user']['user_name'];

    $query = "update job_seeker set language1='$language1', language2='$language2', language3='$language3', language1_know='$language1_know', language2_know='$language2_know', language3_know='$language3_know' where user_id='$user_id' ";
    $result = $conn->query($query);

    if ($result) {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Language details updated successfully!", "type" => "success"];
        header("location: ../?profile=true&id=$user_id");
        exit();
    } else {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Language details not updated successfully!", "type" => "error"];
        header("Location: ../?profile=true&id=$user_id");
        exit();
    }
} elseif (isset($_POST['profile-image-update'])) {
    $user_id = $_POST['user_id'];
    $profile_logo = '0';
    $photo_name = $_FILES['img']['name'];
    if ($_FILES['img']['error'] == 0) {
        $source = $_FILES['img']['tmp_name'];
        $dest = '../upload/' . $photo_name;
        $res = move_uploaded_file($source, $dest);
        if ($res) {
            echo "image uploaded";
            $profile_logo = "http://localhost/jobseek/server/" . $dest;
        } else {
            echo "error";
        }
    }

    $query = "update users SET profile_img='$profile_logo' where user_id=$user_id";
    $result = $conn->query($query);

    if ($result) {
        $_SESSION['user']['profile_img'] = $profile_logo;
        $_SESSION["toast"] = ["message" => "Hi , Your profile image successfully updated!", "type" => "success"];
        header("Location: ../?profile=true&id=$user_id");
        exit();
    } else {
        $_SESSION["toast"] = ["message" => "Hi , Your profile image not updated", "type" => "error"];
        header("Location: ../?profile=true&id=$user_id");
        exit();
    }
} elseif (isset($_POST['hiringBtn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $user_id = $_POST['user_id'];
    $company_logo = $_POST['company_logo'];

    $query = "select * from users where email='$email' AND password='$password'";
    $result = $conn->query($query);

    if ($result->num_rows == 1) {
        $company_name = $_POST['company_name'];
        $job_category = $_POST['job_category'];
        $job_title = $_POST['job_title'];
        $job_role = $_POST['job_role'];
        $salary = $_POST['salary'];
        $experience = $_POST['experience'];
        $job_type = $_POST['job_type'];
        $city = $_POST['city'];
        $description = $_POST['description'];
        $skill1 = $_POST['skill1'];
        $skill2 = $_POST['skill2'];
        $skill3 = $_POST['skill3'];
        $skill4 = $_POST['skill4'];
        $skill5 = $_POST['skill5'];

        $query = "INSERT INTO hiring (
            user_id, email, company_name, job_category, job_title, job_role, salary, experience, job_type, city, description,
            skill1, skill2, skill3, skill4, skill5, company_logo
        ) VALUES (
            '$user_id', '$email', '$company_name', '$job_category', '$job_title', '$job_role', '$salary', '$experience',
            '$job_type', '$city', '$description', '$skill1', '$skill2', '$skill3', '$skill4', '$skill5', '$company_logo'
        )";

        $result = $conn->query($query);

        if ($result) {
            $_SESSION["toast"] = ["message" => "Hi $company_name, Hiring post created successfully!", "type" => "success"];
            header("Location: ../?hiring=true");
            exit();
        } else {
            $_SESSION["toast"] = ["message" => "Hi $company_name, Hiring post created not successfully!", "type" => "error"];
            header("Location: ../?hiring=true");
            exit();
        }
    } else {
        $_SESSION["toast"] = ["message" => "Hi $company_name, Hiring post created not successfully!", "type" => "error"];
        header("Location: ../?hiring=true");
        exit();
    }
} elseif (isset($_POST['job-filter'])) {

    (empty($_POST['city_filter']))
        ? $_SESSION['filter']['city_filter'] = '%%'
        : $_SESSION['filter']['city_filter'] = $_POST['city_filter'];

    (empty($_POST['category_filter']))
        ? $_SESSION['filter']['category_filter'] = '%%'
        : $_SESSION['filter']['category_filter'] = $_POST['category_filter'];

    (empty($_POST['salary_filter']))
        ? $_SESSION['filter']['salary_filter'] = '%%'
        : $_SESSION['filter']['salary_filter'] = $_POST['salary_filter'];

    (empty($_POST['experience_filter']))
        ? $_SESSION['filter']['experience_filter'] = "%%"
        : $_SESSION['filter']['experience_filter'] = $_POST['experience_filter'];

    $_SESSION['filter']['pagination'] = '0';

    header("location: ../?jobs=true");
    exit();
} elseif (isset($_POST['pagination_job'])) {

    (empty($_POST['city_filter']))
        ? $_SESSION['filter']['city_filter'] = '%%'
        : $_SESSION['filter']['city_filter'] = $_POST['city_filter'];

    (empty($_POST['category_filter']))
        ? $_SESSION['filter']['category_filter'] = '%%'
        : $_SESSION['filter']['category_filter'] = $_POST['category_filter'];

    (empty($_POST['salary_filter']))
        ? $_SESSION['filter']['salary_filter'] = '%%'
        : $_SESSION['filter']['salary_filter'] = $_POST['salary_filter'];

    (empty($_POST['experience_filter']))
        ? $_SESSION['filter']['experience_filter'] = "%%"
        : $_SESSION['filter']['experience_filter'] = $_POST['experience_filter'];

    (empty($_POST['pagination_job']))
        ? $_SESSION['filter']['pagination'] = '0'
        : $_SESSION['filter']['pagination'] = $_POST['pagination_job'];

    header("location: ../?jobs=true");
    exit();
} elseif (isset($_POST['pagination-job-next'])) {
    (empty($_POST['city_filter']))
        ? $_SESSION['filter']['city_filter'] = '%%'
        : $_SESSION['filter']['city_filter'] = $_POST['city_filter'];

    (empty($_POST['category_filter']))
        ? $_SESSION['filter']['category_filter'] = '%%'
        : $_SESSION['filter']['category_filter'] = $_POST['category_filter'];

    (empty($_POST['salary_filter']))
        ? $_SESSION['filter']['salary_filter'] = '%%'
        : $_SESSION['filter']['salary_filter'] = $_POST['salary_filter'];

    (empty($_POST['experience_filter']))
        ? $_SESSION['filter']['experience_filter'] = "%%"
        : $_SESSION['filter']['experience_filter'] = $_POST['experience_filter'];

    $_SESSION['filter']['pagination'] = ($_POST['pagination-job-next'] == '90') ? $_POST['pagination-job-next'] : $_POST['pagination-job-next'] + 10;


    header("location: ../?jobs=true");
    exit();
} elseif (isset($_POST['pagination-job-before'])) {
    (empty($_POST['city_filter']))
        ? $_SESSION['filter']['city_filter'] = '%%'
        : $_SESSION['filter']['city_filter'] = $_POST['city_filter'];

    (empty($_POST['category_filter']))
        ? $_SESSION['filter']['category_filter'] = '%%'
        : $_SESSION['filter']['category_filter'] = $_POST['category_filter'];

    (empty($_POST['salary_filter']))
        ? $_SESSION['filter']['salary_filter'] = '%%'
        : $_SESSION['filter']['salary_filter'] = $_POST['salary_filter'];

    (empty($_POST['experience_filter']))
        ? $_SESSION['filter']['experience_filter'] = "%%"
        : $_SESSION['filter']['experience_filter'] = $_POST['experience_filter'];

    $_SESSION['filter']['pagination'] = ($_POST['pagination-job-before'] == '0') ? $_POST['pagination-job-before'] : $_POST['pagination-job-before'] - 10;

    header("location: ../?jobs=true&city_filter=$city_filter&category_filter=$category_filter&salary_filter=$salary_filter&experience_filter=$experience_filter&pagination=$pagination");
    exit();
} elseif (isset($_POST['applyBtn'])) {

    //this user id that apply for job
    $user_id = $_POST['user_id'];

    //this is from hiring post
    $hiring_id = $_POST['hiring_id'];
    $job_title = $_POST['job_title'];
    $company_name = $_POST['company_name'];

    $query_user = "select * from users where user_id=$user_id";
    $result_user = $conn->query($query_user);

    if ($result_user) {
        foreach ($result_user as $row) {
            $user_name = $row['user_name'];
            $gender = $row['gender'];
            $email = $row['email'];
            $mobile = $row['mobile'];
            $city = $row['city'];
            $birth_date = $row['birth_date'];
            // insert data into apply tbl 
            $query = "INSERT INTO apply ( user_id_apply, user_name, gender, email, mobile, city, birth_date, hiring_id, job_title, company_name) VALUES ($user_id, '$user_name', '$gender', '$email', '$mobile', '$city', '$birth_date', $hiring_id, '$job_title', '$company_name')";
            $result = mysqli_query($conn, $query);


            if ($result) {
                $_SESSION["toast"] = ["message" => "Hi $user_name, Apply successfully done!", "type" => "success"];
                header("location: ../?apply=true&job=$hiring_id");
            } else {
                $_SESSION["toast"] = ["message" => "Hi $user_name, Apply not successfully done, try again.", "type" => "error"];
                header("location: ../?apply=true&job=$hiring_id");
            }
        }
    }
} elseif (isset($_POST['applyBtn-cancel'])) {
    //this user id that apply for job
    $user_id = $_POST['user_id'];

    //this is from hiring post
    $hiring_id = $_POST['hiring_id'];

    $user_name = $_SESSION['user']['user_name'];

    $query = "DELETE FROM `apply` WHERE hiring_id=$hiring_id AND user_id_apply=$user_id";
    $result = mysqli_query($conn, $query);


    if ($result) {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Apply request successfully cancel!", "type" => "success"];
        header("location: ../?apply=true&job=$hiring_id");
        exit();
    } else {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Apply request cancel failed!", "type" => "error"];
        header("location: ../?apply=true&job=$hiring_id&status=2");
        exit();
    }
} elseif (isset($_POST['delete-hiring'])) {
    $hiring_id = $_POST['hiring_id'];

    $user_name = $_SESSION['user']['user_name'];

    $query = "DELETE FROM `hiring` WHERE hiring_id=$hiring_id";
    $result = $conn->query($query);
    if ($result) {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Hiring post successfully deleted!", "type" => "success"];
        header("location: ../?hiring=true");
        exit();
    } else {
        $_SESSION["toast"] = ["message" => "Hi $user_name, Hiring post not successfully deleted!", "type" => "error"];
        header("location: ../?hiring=true");
        exit();
    }
} elseif (isset($_POST['edit-hiring'])) {
    $hiring_id = $_POST['hiring_id'];
    if (!empty($hiring_id)) {
        $_SESSION['edit_hiring_id'] = $hiring_id;
        header("location: ../?hiring-update=true");
        exit();
    }
} elseif (isset($_POST['hiring-update-Btn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $user_id = $_POST['user_id'];

    $query = "select * from users where email='$email' AND password='$password'";
    $result = $conn->query($query);

    $hiring_id = $_SESSION['edit_hiring_id'];
    unset($_SESSION['edit_hiring_id']);

    if ($result->num_rows == 1) {
        $company_name = $_POST['company_name'];
        $job_category = $_POST['job_category'];
        $job_title = $_POST['job_title'];
        $job_role = $_POST['job_role'];
        $salary = $_POST['salary'];
        $experience = $_POST['experience'];
        $job_type = $_POST['job_type'];
        $city = $_POST['city'];
        $description = $_POST['description'];
        $skill1 = $_POST['skill1'];
        $skill2 = $_POST['skill2'];
        $skill3 = $_POST['skill3'];
        $skill4 = $_POST['skill4'];
        $skill5 = $_POST['skill5'];

        $query = "UPDATE hiring SET user_id = '$user_id', email = '$email', company_name = '$company_name', job_category = '$job_category', job_title = '$job_title', job_role = '$job_role', salary = '$salary', experience = '$experience', job_type = '$job_type', city = '$city', description = '$description', skill1 = '$skill1', skill2 = '$skill2', skill3 = '$skill3', skill4 = '$skill4', skill5 = '$skill5' WHERE hiring_id = $hiring_id";

        $result = $conn->query($query);

        if ($result) {
            $_SESSION["toast"] = ["message" => "Hi $company_name, Hiring post successfully updated!", "type" => "success"];
            header("Location: ../?hiring=true");
            exit();
        } else {
            $_SESSION["toast"] = ["message" => "Hi $company_name, Hiring post not successfully updated!", "type" => "error"];
            header("Location: ../?hiring=true");
            exit();
        }
    } else {
        $_SESSION["toast"] = ["message" => "Hi $company_name, Hiring post not successfully updated!", "type" => "error"];
        header("Location: ../?hiring=true");
        exit();
    }
} elseif (isset($_POST['hiring-update-cancel-Btn'])) {
    header("Location: ../?hiring=true");
} elseif (isset($_POST['hiring-appicants'])) {
    $hiring_id = $_POST['hiring_id'];
    $_SESSION['hiring_id_applicants'] = $hiring_id;
    header("location: ../?applicants=true");
} elseif (isset($_POST['approve_apply_btn'])) {
    echo "ok";
    $user_id_apply = $_POST['user_id_apply'];
    $hiring_id = $_POST['hiring_id'];

    $query = "update apply SET apply_status='approve' where user_id_apply=$user_id_apply AND hiring_id=$hiring_id";
    $result = $conn->query($query);

    if ($result) {
        header("location: ../?applicants=true&approve=1");
        exit();
    } else {
        header("location: ../?applicants=true&approve=0");
        exit();
    }
} elseif (isset($_POST['reject_apply_btn'])) {
    echo "ok";
    $user_id_apply = $_POST['user_id_apply'];
    $hiring_id = $_POST['hiring_id'];

    echo "$user_id_apply && $hiring_id";

    $query = "update apply SET apply_status='reject' where user_id_apply=$user_id_apply AND hiring_id=$hiring_id";
    echo $query;
    $result = $conn->query($query);

    if ($result) {
        header("location: ../?applicants=true&reject=1");
        exit();
    } else {
        header("location: ../?applicants=true&reject=0");
        exit();
    }
} elseif (isset($_POST['home-search-btn'])) {
    $experience_search = ($_POST['experience_search'] == "") ? '%' : $_POST['experience_search'];
    $job_name_search = ($_POST['job_name_search'] == "") ? '%' : "%" . $_POST['job_name_search'] . "%";
    $location_search = ($_POST['location_search'] == "") ? '%' : $_POST['location_search'];

    echo "ex : $experience_search <br> job: $job_name_search <br> location : $location_search";

    header("location: ../?jobs=true&category_filter=$job_name_search&city_filter=$location_search&experience_filter=$experience_search");
    exit();
} elseif (isset($_POST['company-filter'])) {

    $_SESSION['filter']['category_filter'] = ($_POST['category_filter'] == '') ? '%%' : $_POST['category_filter'];

    header("location: ../?company=true?category_filter=$category_filter");
    exit();
} elseif (isset($_FILES['resume-file'])) {
    $user_id = $_POST['user_id'];
    $resume_file = '0';
    $resume_name = $_FILES['resume-file']['name'];
    if ($_FILES['resume-file']['error'] == 0) {
        $source = $_FILES['resume-file']['tmp_name'];
        $dest = '../resume/' . $resume_name;
        $res = move_uploaded_file($source, $dest);
        if ($res) {
            echo "resume uploaded";
            $resume_path = "http://localhost/jobseek/server/" . $dest;
            // echo '<br>'.$resume_path;
        } else {
            echo "error";
        }
    }

    $query = "update users SET resume_file='$resume_path' where user_id=$user_id";
    $result = $conn->query($query);

    if ($result) {
        $_SESSION["toast"] = ["message" => "Hi , Your resume uploaded successfully!", "type" => "success"];
        header("Location: ../?profile=true&id=$user_id");
        exit();
    } else {
        $_SESSION["toast"] = ["message" => "Hi , Your resume not uploaded", "type" => "error"];
        header("Location: ../?profile=true&id=$user_id");
        exit();
    }
}
