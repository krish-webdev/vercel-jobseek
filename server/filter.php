<?php

// this filter for company page top section
session_start();

if(isset($_POST['company_filter'])) {
    $_SESSION['filter']['category_filter'] = $_POST['company_filter'];
    // echo $_SESSION['filter']['category_filter'];
    header("location: ../?company=true");
    exit();
}

// this filter for home page badge
elseif(isset($_GET['salary_filter'])) {
    $_SESSION['filter']['salary_filter'] = $_GET['salary_filter'].'+';
    header("location: ../?jobs=true");
    exit();
}

elseif(isset($_GET['category_filter'])) {

    $_SESSION['filter']['category_filter'] = '%'.$_GET['category_filter'].'%';
    header("location: ../?jobs=true");
    exit(); 

}

elseif(isset($_GET['city_filter'])) {
    $_SESSION['filter']['city_filter'] = $_GET['city_filter'];
    header("location: ../?jobs=true");
    exit();
}

elseif(isset($_GET['experience_filter'])) {
    $_SESSION['filter']['experience_filter'] = $_GET['experience_filter'];
    header("location: ../?jobs=true");
    exit();
}

//this filter for home page company card

elseif(isset($_GET['company_category_filter'])) {
    $_SESSION['filter']['category_filter'] = $_GET['company_category_filter'];
    header("location: ../?company=true");
    exit();
}

?>