<!DOCTYPE html>
<html lang="en">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="./public/apply.css">

</head>

<body>

    <?php
    if (!isset($_GET['apply']) && !isset($_SESSION['user'])) {
        header("location: ../?login=true");
        exit();
    } elseif (!isset($_SESSION['user'])) {
        header("location: ./?login=true");
        exit();
    } else {
    ?>

        <?php include("./server/db.php") ?>

        <!-- this prepare toast messege  -->
        <?php

            $toastMessage = "";
            $toastType = "";
            if (isset($_SESSION['toast'])) {
                $toastMessage = $_SESSION['toast']['message'];
                $toastType = $_SESSION['toast']['type'];
                unset($_SESSION['toast']);
            }
        ?>
        <?php if ($toastMessage !== "") { ?>
            <div id="toast" class="toast <?= $toastType ?>">
                <span class="toast-icon">
                    <img src="./img/other/<?= $toastType === 'success' ? 'true' : 'false' ?>.png" height="18px" alt="">
                </span>
                <span><?= htmlspecialchars($toastMessage) ?></span>
            </div>
        <?php } ?>


        <?php
        $user_id = (isset($_SESSION['user']['user_id'])) ? $_SESSION['user']['user_id'] : 0;
        $hiring_id = $_GET['job'];

        //check user is apply for this job or not
        $query = "select * from apply where user_id_apply=$user_id AND hiring_id=$hiring_id";
        $result = $conn->query($query);
        if ($result->num_rows == 1) {
            $apply_status = "applied";
        } else {
            $apply_status = "not apply";
        }
        ?>


        <!-- header file  -->
        <?php
        include("./client/header.php");
        ?>


        <div class="container">
            <div class="row">

                <div class="col-8">
                    <?php
                    $hiring_id = $_GET['job'];
                    $query = "select h.*, u.profile_img from hiring h JOIN users u ON h.user_id = u.user_id where h.hiring_id=$hiring_id";
                    $result = $conn->query($query);
                    if ($result) {
                        foreach ($result as $row) {
                            $company_name = ucwords($row['company_name']);
                            $job_title = ucwords($row['job_title']);
                            $experience = ucfirst($row['experience']);
                            $salary = $row['salary'];
                            $city = $row['city'];
                            $job_type = $row['job_type'];
                            $job_role = $row['job_role'];
                            $job_category = $row['job_category'];
                            $description = $row['description'];
                            $skill1 = ucfirst($row['skill1']);
                            $skill2 = ucfirst($row['skill2']);
                            $skill3 = ucfirst($row['skill3']);
                            $skill4 = ucfirst($row['skill4']);
                            $skill5 = ucfirst($row['skill5']);

                            $company_logo = $row['profile_img'];
                            $first_letter = !empty($company_name) ? strtoupper(substr($company_name, 0, 1)) : '';

                            $post_date = new DateTime($row['date']); // assuming 'date' is in 'YYYY-MM-DD' format
                            $today = new DateTime();
                            $interval = $today->diff($post_date);
                            $days_ago = $interval->days;

                            $colors = ['bg-pink', 'bg-purple', 'bg-blue', 'bg-orange', 'bg-red', 'bg-green', 'bg-sky'];
                            $color_class = $colors[array_rand($colors)];

                            // Display format
                            if ($post_date > $today) {
                                $posted = "In future";
                            } elseif ($days_ago == 0) {
                                $posted = "Today";
                            } elseif ($days_ago == 1) {
                                $posted = "1 day ago";
                            } else {
                                $posted = "$days_ago days ago";
                            }


                            echo '<div class="job-card g-0 align-items-start">';
                                    echo ($company_logo=='0')
                                        ? "<div class='company-icon {$color_class}'>$first_letter</div>"
                                        : "<div class='company-icon '> <img style='width: 100%; height: 100%; border-radius: 12px;' src='$company_logo'> </div>";
                                        
                            echo <<<HTML
                                        <div>
                                            <div class="job-title">$job_title</div>
                                            <div class="company-name">$company_name</div>
                                            <div class="job-meta d-flex flex-wrap mt-2">
                                                <span class="border-right"><i class="bi bi-briefcase"></i> $experience </span>
                                                <span><i class="bi bi-currency-rupee"></i> $salary </span>
                                            </div>
                                            <div class="job-meta d-flex flex-wrap mt-2">
                                                <span class="border-right"><i class="bi bi-pin"></i> $job_type </span>
                                                <span><i class="bi bi-geo-alt"></i> $city </span>
                                            </div>
                                            <div class="job-meta d-flex flex-wrap mt-2">
                                                
                                            </div>
                                            
                                            <div class="job-meta post-date d-flex flex-wrap mt-2">
                                                <div class="post-data-inside">
                                                    <div class="posted-date border-right">Posted : <span> $posted </span> </div>
                                                    <div class="posted-date">Applicants : <span> 100+ </span> </div>
                                                </div>
                                                <div>
                                                    <form action="./server/server.php" method="post">
                                                        <input type="hidden" name="user_id" value="$user_id">
                                                        <input type="hidden" name="hiring_id" value="$hiring_id">
                                                        <input type="hidden" name="job_title" value="$job_title">
                                                        <input type="hidden" name="company_name" value="$company_name">
                            HTML;
                            if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'job_seeker') {
                                echo ($apply_status == "applied") ? '<button type="submit" class="apply-cancel-btn" name="applyBtn-cancel">Cancel Application</button>' : '<button type="submit" class="apply-btn" name="applyBtn">Apply</button>';
                            }
                            echo <<<HTML
                                                    </form>
                                                </div>
                                            </div>
                                            <!-- <div class=""> $posted </div> -->
                                        </div>
                                    </div>
                                    <div class="job-card">
                                        <div class="job-description">
                                            <div class="job-meta description-etc d-flex flex-wrap mt-2">
                                                <div class="post-data-inside">
                                                    <span class="dark-span">Job Role : </span> <span class="light-span">$job_role </span>
                                                </div>
                                            </div>
                                            <div class="job-meta description-etc d-flex flex-wrap mt-2">
                                                <div class="post-data-inside">
                                                    <span class="dark-span">Job category : </span> <span class="light-span">$job_category </span>
                                                </div>
                                            </div>
                                            
                                            
                                            <h4>Job description</h4>
                                            <div>
                                                $description
                                            </div>

                                            <div class="skills">
                                                <h4>Key Skills</h4>
                                                <div class="skills-tags"> 
                            HTML;
                            echo (!empty($skill1)) ? "<span class='skill-tag'> $skill1 </span>" : "";
                            echo (!empty($skill2)) ? "<span class='skill-tag'> $skill2 </span>" : "";
                            echo (!empty($skill3)) ? "<span class='skill-tag'> $skill3 </span>" : "";
                            echo (!empty($skill4)) ? "<span class='skill-tag'> $skill4 </span>" : "";
                            echo (!empty($skill5)) ? "<span class='skill-tag'> $skill5 </span>" : "";
                            echo <<<HTML
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                            
                                
                            HTML;
                        }
                    }
                    ?>
                </div>

                <div class="col-2">

                </div>


            </div>
        </div>



        <!-- footer file  -->
        <?php
        include("./client/footer.php");
        ?>

        <!-- this is for toast message  -->
        <script>
            function showToast() {
                const toast = document.getElementById("toast");
                toast.classList.add("show");
                setTimeout(() => {
                    toast.classList.remove("show");
                }, 6000);
            }

            window.addEventListener("DOMContentLoaded", () => {
                const toast = document.getElementById("toast");
                if (toast) {
                    showToast();
                }
            });
        </script>

    <?php } ?>

    <!-- Bootstrap icons + JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>