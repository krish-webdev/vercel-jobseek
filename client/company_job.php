<html lang="en">

<head>
    <link rel="stylesheet" href="./public/company_job.css" />
    <link rel="stylesheet" href="./public/jobs.css">
    <link rel="stylesheet" href="./script/bootstrap.css">
</head>

<body>

    <?php require("./server/db.php") ?>

    <?php include("./client/header.php") ?>

    <div class="header-container">
        <div class="top-strip">
            <!-- <span class="claim-text">Your company? <a href="#">Claim now</a></span> -->
        </div>

        <div class="company-section">

            <?php
            $company_id = $_GET['company'];
            $query = "select * from users where user_id=$company_id AND role='company_recruiter'";
            $result = $conn->query($query);

            if ($result) {
                foreach ($result as $row) {
                    $company_name = $row['user_name'];
                    $company_category = $row['company_category'];
                    $email = $row['email'];

                    $company_logo = $row['profile_img'];
                    $first_letter = !empty($company_name) ? strtoupper(substr($company_name, 0, 1)) : '';

                    $colors = ['bg-pink', 'bg-purple', 'bg-blue', 'bg-orange', 'bg-red', 'bg-green', 'bg-sky'];
                    $color_class = $colors[array_rand($colors)];

                    echo <<<HTML
                            <div class="company-inner">
                                <div class="logo">
                            HTML;
                                echo ($company_logo=='0') 
                                    ? "<div class='logo-text $color_class'>$first_letter</div>"
                                    : "<div class='logo-text'> <img src='$company_logo' alt='logo'> </div>";
                                    
                    echo <<<HTML
                                </div>

                                <div class="company-details">
                                    <h2 class="company-name">$company_name</h2>
                                    <div class="tags">
                                        <span class="tag">$company_category</span>
                                        <span class="tag">$email</span>
                                    </div>
                                </div>
                            </div>
                        HTML;
                }
            } else {
                header("location: ./?company=true");
                exit();
            }

            ?>

        </div>

        <div class="navigation-tabs">
            <div class="mb-3">
                <span class="tab active">Jobs</span>
            </div>
            <div>
            <?php
                $company_id = $_GET['company'];
                $query = "select h.*, u.profile_img from hiring h JOIN users u ON h.user_id = u.user_id where h.user_id=$company_id";

                $result = $conn->query($query);
                
                if ($result) {
                    foreach ($result as $row) {
                        $hiring_id = $row['hiring_id'];
                        $company_name = ucwords($row['company_name']);
                        $job_title = ucwords($row['job_title']);
                        $experience = ucfirst($row['experience']);
                        $salary = $row['salary'];
                        $city = $row['city'];
                        $description = $row['description'];
                        $skill1 = ucfirst($row['skill1']);
                        $skill2 = ucfirst($row['skill2']);
                        $skill3 = ucfirst($row['skill3']);
                        $skill4 = ucfirst($row['skill4']);
                        $skill5 = ucfirst($row['skill5']);
                        
                        $first_letter = !empty($company_name) ? strtoupper(substr($company_name, 0, 1)) : '*';
                        $company_logo = $row['profile_img'];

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
                            $posted = "Today post";
                        } elseif ($days_ago == 1) {
                            $posted = "1 day ago post";
                        } else {
                            $posted = "$days_ago days ago post";
                        }


                        echo <<<HTML
                                        <a href="./?apply=true&job=$hiring_id" class="job-card-link">
                                            <div class="job-card g-0 align-items-start">
                                HTML;
                                                echo ($company_logo=='0')
                                                    ? "<div class='company-icon {$color_class}'>$first_letter</div>"
                                                    : "<div class='company-icon {$color_class}'> <img src='$company_logo' alt='logo'> </div>";
                        echo <<<HTML
                                                <div>
                                                    <div class="job-title">$job_title</div>
                                                    <div class="company-name">$company_name</div>
                                                    <div class="job-meta d-flex flex-wrap mt-2">
                                                        <span><i class="bi bi-briefcase"></i> $experience </span>
                                                        <span><i class="bi bi-currency-rupee"></i> $salary </span>
                                                        <span><i class="bi bi-geo-alt"></i> $city </span>
                                                    </div>
                                                        
                                                    <div class="job-description line-clamp-4">
                                                        $description
                                                    </div>
                                                            
                                                    <div class="d-flex flex-wrap gap-2">
                                    HTML;

                        echo (!empty($skill1)) ? "<span class='skill-tag'> $skill1 </span>" : "";
                        echo (!empty($skill2)) ? "<span class='skill-tag'> $skill2 </span>" : "";
                        echo (!empty($skill3)) ? "<span class='skill-tag'> $skill3 </span>" : "";
                        echo (!empty($skill4)) ? "<span class='skill-tag'> $skill4 </span>" : "";
                        echo (!empty($skill5)) ? "<span class='skill-tag'> $skill5 </span>" : "";
                        echo <<<HTML
                                        </div>
                                                    
                                                    <div class="posted-date"> $posted </div>
                                                </div>
                                            </div>
                                                    
                                        </a>
                                HTML;
                    }
                }
            ?>
            </div>
        </div>
    </div>

    <?php include("./client/footer.php") ?>

</body>

</html>