<!DOCTYPE html>
<html lang="en">

<head>

    <link rel="stylesheet" href="./public/jobs.css">

    <script src="./script/jquery.js"></script>

</head>

<body>

    <!-- this variable for filter  -->
    <?php
    include("./server/db.php");
    $city_filter = '%';
    $category_filter = '%';
    $salary_filter = '%';
    $experience_filter = '%';
    $pagination = '0';

    if (isset($_SESSION['filter']['city_filter'])) {
        (!empty($_SESSION['filter']['city_filter']))
            ? $city_filter = $_SESSION['filter']['city_filter']
            : $city_filter = '%';
    }
    // echo "city filter : $city_filter<br>";
    if (isset($_SESSION['filter']['category_filter'])) {
        (!empty($_SESSION['filter']['category_filter']))
            ? $category_filter = $_SESSION['filter']['category_filter']
            : $category_filter = '%';
    }
    // echo "category filter : $category_filter<br>";
    if (isset($_SESSION['filter']['salary_filter'])) {
        (!empty($_SESSION['filter']['salary_filter']))
            ? $salary_filter = $_SESSION['filter']['salary_filter']
            : $salary_filter = '%';
    }
    // echo "salary filter : $salary_filter<br>";
    if (isset($_SESSION['filter']['experience_filter'])) {
        (!empty($_SESSION['filter']['experience_filter']))
            ? $experience_filter = $_SESSION['filter']['experience_filter']
            : $experience_filter = '%';
    }
    // echo "experience filter : $experience_filter<br>";
    if (isset($_SESSION['filter']['pagination'])) {
        $pagination = $_SESSION['filter']['pagination'];
    }

    unset($_SESSION['filter']);
    ?>

    <?php
    include("./client/header.php");
    ?>

    <div class="container mt-3">
        <div class="row">
            <!-- left section  -->
            <div class="col-3">
                <div class="filter-sidebar">
                    <h2>All Filters</h2>

                    <form action="./server/server.php" method="post">

                        <div class="filter-section">
                            <div class="filter-header" onclick="toggleFilter(this)">
                                <span>Category</span>
                                <span class="toggle-icon">-</span>
                            </div>
                            <div class="filter-body">
                                <?php
                                $query = "select * from category";
                                $result = $conn->query($query);
                                foreach ($result as $row) {
                                    $category = $row['category'];
                                    echo ($category_filter == $category) ? "<label><input type='checkbox' name='category_filter' class='category_filter' value='$category' checked/> $category </label>" : "<label><input type='checkbox' name='category_filter' class='category_filter' value='$category'/> $category </label>";
                                }
                                ?>
                            </div>
                        </div>


                        <div class="filter-section">
                            <div class="filter-header" onclick="toggleFilter(this)">
                                <span>Location</span>
                                <span class="toggle-icon">-</span>
                            </div>
                            <div class="filter-body">
                                <?php

                                $query = "select * from city";
                                $result = $conn->query($query);
                                if ($result) {
                                    $count = 0;
                                    foreach ($result as $row) {
                                        $count++;
                                        $city = $row['city'];
                                        echo ($city_filter == $city) ? "<label><input type='checkbox' name='city_filter' class='city_filter' value='$city' checked/> $city</label>" : "<label><input type='checkbox' name='city_filter' class='city_filter' value='$city'/> $city</label>";
                                        if ($count == 5) {
                                            break;
                                        }
                                    }
                                }
                                ?>

                            </div>
                        </div>


                        <div class="filter-section">
                            <div class="filter-header" onclick="toggleFilter(this)">
                                <span>Salary</span>
                                <span class="toggle-icon">-</span>
                            </div>
                            <div class="filter-body">
                                <?php
                                echo ($salary_filter == "Not Disclosed")
                                    ? "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='%Not Disclosed%' checked /> Not Disclosed</label>"
                                    : "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='%Not Disclosed%' /> Not Disclosed</label>";

                                echo ($salary_filter == "10000 Below")
                                    ? "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='%10000 Below%' checked /> 10000 Below</label>"
                                    : "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='%10000 Below%' /> 10000 Below</label>";

                                echo ($salary_filter == "10000-20000")
                                    ? "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='10000-20000' checked /> 10000-20000</label>"
                                    : "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='10000-20000' /> 10000-20000</label>";

                                echo ($salary_filter == "20000-30000")
                                    ? "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='20000-30000' checked /> 20000-30000</label>"
                                    : "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='20000-30000' /> 20000-30000</label>";

                                echo ($salary_filter == "30000-40000")
                                    ? "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='30000-40000' checked /> 30000-40000</label>"
                                    : "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='30000-40000' /> 30000-40000</label>";

                                echo ($salary_filter == "40000-50000")
                                    ? "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='40000-50000' checked /> 40000-50000</label>"
                                    : "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='40000-50000' /> 40000-50000</label>";

                                echo ($salary_filter == "50000+")
                                    ? "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='50000+' checked /> 50000+</label>"
                                    : "<label><input type='checkbox' name='salary_filter' class='salary_filter' value='50000+' /> 50000+</label>";
                                ?>
                            </div>
                        </div>


                        <div class="filter-section">
                            <div class="filter-header" onclick="toggleFilter(this)">
                                <span>Experience</span>
                                <span class="toggle-icon">-</span>
                            </div>
                            <div class="filter-body">
                                <?php
                                $experience_options = ["fresher", "1Yrs", "2Yrs", "3Yrs", "4Yrs", "5Yrs"];

                                foreach ($experience_options as $exp) {
                                    echo ($experience_filter == $exp)
                                        ? "<label><input type='checkbox' name='experience_filter' class='experience_filter' value='$exp' checked /> " . ucfirst($exp) . "</label>"
                                        : "<label><input type='checkbox' name='experience_filter' class='experience_filter' value='$exp' /> " . ucfirst($exp) . "</label>";
                                }
                                ?>
                            </div>
                        </div>

                        <input type="submit" value="Apply" class="filter-btn" name="job-filter">
                        <input type="reset" value="Reset" class="filter-btn">
                    </form>
                    <script>
                        //this is for category filter
                        $(document).ready(function() {
                            $('.category_filter').on('change', function() {
                                if ($(this).is(':checked')) {
                                    $('.category_filter').not(this).prop('checked', false);
                                }
                            });
                        });
                        //this is for city filter
                        $(document).ready(function() {
                            $('.city_filter').on('change', function() {
                                if ($(this).is(':checked')) {
                                    $('.city_filter').not(this).prop('checked', false);
                                }
                            });
                        });
                        //this is for salary filter
                        $(document).ready(function() {
                            $('.salary_filter').on('change', function() {
                                if ($(this).is(':checked')) {
                                    $('.salary_filter').not(this).prop('checked', false);
                                }
                            });
                        });
                        //this is for experience filter
                        $(document).ready(function() {
                            $('.experience_filter').on('change', function() {
                                if ($(this).is(':checked')) {
                                    $('.experience_filter').not(this).prop('checked', false);
                                }
                            });
                        });
                        //this is for reset button
                        $(document).ready(function() {
                            $('input[type="reset"]').click(function(e) {
                                e.preventDefault();

                                $('input[type="checkbox"]').prop('checked', false);

                            });
                        });
                    </script>
                </div>
            </div>

            <!-- center section  -->
            <div class="col-6">

                <?php
                
                $query = "select h.*, u.profile_img from hiring h JOIN users u ON h.user_id = u.user_id where h.city LIKE '$city_filter' AND h.job_category LIKE '$category_filter' AND h.salary LIKE '$salary_filter' AND h.experience LIKE '$experience_filter' ORDER BY date DESC LIMIT 10 OFFSET $pagination";
                
                $result = $conn->query($query);
                $result_start = $pagination + 1;
                $result_end = $pagination + 10;
                $result_count = 0;
                echo <<<HTML
                        <div style="font-size: 12px">$result_start-$result_end of $result->num_rows Jobs</div>
                    HTML;
                if ($result) {
                    foreach ($result as $row) {
                        $result_count++;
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
                                            : "<div class='company-icon '><img src='$company_logo' alt='logo'></div>";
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

                        // this is registration ad 
                        if ($result_count == 5) {
                            echo <<<HTML
                                    <div class="register-ad">
                                        <div class="logo-columns">
                                            <!-- Scroll Up Column -->
                                            <div class="scroll-area">
                                                <div class="scroll-column scroll-up">
                                                    <!-- original set -->
                                                    <div class="logo-box"><img src="./img/jobs/company/swiggy.png" alt="Flipkart"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/tcs.png" alt="Dell"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/wipro.png" alt="Tata"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/airtel.png" alt="Zomato"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/hdfc.png" alt="Goibibo"></div>
                                                    <div class="logo-box"><img src="https://logo.clearbit.com/kotak.com" alt=""></div>
                                                    <!-- duplicate set for loop -->
                                                    <div class="logo-box"><img src="./img/jobs/company/swiggy.png" alt="Flipkart"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/tcs.png" alt="Dell"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/wipro.png" alt="Tata"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/airtel.png" alt="Zomato"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/hdfc.png" alt="Goibibo"></div>
                                                    <div class="logo-box"><img src="https://logo.clearbit.com/kotak.com" alt=""></div>
                                                </div>
                                            </div>

                                            <!-- Scroll Down Column -->
                                            <div class="scroll-area">
                                                <div class="scroll-column scroll-down">
                                                    <!-- original set -->
                                                    <div class="logo-box"><img src="./img/jobs/company/amazon.png" alt="Amazon"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/goibibo.png" alt="Goibibo"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/zomato.png" alt="Zomato"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/tata.png" alt="Tata"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/dell.png" alt="Dell"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/flipkart.png" alt="Flipkart"></div>
                                                    <!-- duplicate set for loop -->
                                                    <div class="logo-box"><img src="./img/jobs/company/amazon.png" alt="Amazon"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/goibibo.png" alt="Goibibo"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/zomato.png" alt="Zomato"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/tata.png" alt="Tata"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/dell.png" alt="Dell"></div>
                                                    <div class="logo-box"><img src="./img/jobs/company/flipkart.png" alt="Flipkart"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="content">
                                            <h2>Make the most out of Naukri by registering for free!</h2>
                                            <div class="flex">
                                                <div class="benefits">
                                                    <p>Personalised recommendations</p>
                                                    <p>Recruiters directly reach out</p>
                                                </div>
                                                <div class="benefits">
                                                    <p>Real-time updates</p>
                                                    <p>Boost visibility</p>
                                                </div>
                                            </div>
                                            <a href="./?register=true" class="register-add-btn" style="text-decoration:none;">Register for free</a>
                                        </div>
                                    </div>
                                HTML;
                        }
                    }
                }
                ?>




                <!-- pagination code  -->
                <div class="pagination">
                    <form method="post" action="./server/server.php">
                        <input type="hidden" name="city_filter" value="<?= $city_filter ?>">
                        <input type="hidden" name="category_filter" value="<?= $category_filter ?>">
                        <input type="hidden" name="salary_filter" value="<?= $salary_filter ?>">
                        <input type="hidden" name="experience_filter" value="<?= $experience_filter ?>">
                        <div class="pagination-wrapper">
                            <button type="submit" name="pagination-job-before" value="<?php echo $pagination ?>" class="nav-button">&lt; Previous</button>

                            <div class="pagination-list">

                                <?php
                                echo ($pagination == '0')
                                    ? "<button type='submit' name='pagination_job' value='0' class='page-button active'>1</button>"
                                    : "<button type='submit' name='pagination_job' value='0' class='page-button'>1</button>";

                                echo ($pagination == '10')
                                    ? "<button type='submit' name='pagination_job' value='10' class='page-button active'>2</button>"
                                    : "<button type='submit' name='pagination_job' value='10' class='page-button'>2</button>";

                                echo ($pagination == '20')
                                    ? "<button type='submit' name='pagination_job' value='20' class='page-button active'>3</button>"
                                    : "<button type='submit' name='pagination_job' value='20' class='page-button'>3</button>";

                                echo ($pagination == '30')
                                    ? "<button type='submit' name='pagination_job' value='30' class='page-button active'>4</button>"
                                    : "<button type='submit' name='pagination_job' value='30' class='page-button'>4</button>";

                                echo ($pagination == '40')
                                    ? "<button type='submit' name='pagination_job' value='40' class='page-button active'>5</button>"
                                    : "<button type='submit' name='pagination_job' value='40' class='page-button'>5</button>";

                                echo ($pagination == '50')
                                    ? "<button type='submit' name='pagination_job' value='50' class='page-button active'>6</button>"
                                    : "<button type='submit' name='pagination_job' value='50' class='page-button'>6</button>";

                                echo ($pagination == '60')
                                    ? "<button type='submit' name='pagination_job' value='60' class='page-button active'>7</button>"
                                    : "<button type='submit' name='pagination_job' value='60' class='page-button'>7</button>";

                                echo ($pagination == '70')
                                    ? "<button type='submit' name='pagination_job' value='70' class='page-button active'>8</button>"
                                    : "<button type='submit' name='pagination_job' value='70' class='page-button'>8</button>";

                                echo ($pagination == '80')
                                    ? "<button type='submit' name='pagination_job' value='80' class='page-button active'>9</button>"
                                    : "<button type='submit' name='pagination_job' value='80' class='page-button'>9</button>";

                                echo ($pagination == '90')
                                    ? "<button type='submit' name='pagination_job' value='90' class='page-button active'>10</button>"
                                    : "<button type='submit' name='pagination_job' value='90' class='page-button'>10</button>";
                                ?>

                            </div>

                            <button type="submit" name="pagination-job-next" value="<?php echo $pagination ?>" class="nav-button">Next &gt;</button>
                        </div>
                    </form>

                </div>


            </div>


            <!-- right section  -->
            <div class="col-2 ad-section-max">

                <div class="ad-section">
                    <!-- First Box -->
                    <div class="box">
                        <h4>See 85 jobs in Featured Companies</h4>
                        <div class="company-logos">
                            <img src="./img/jobs/company/add1.png" alt="Kyndryl" height="30">
                            <img src="./img/jobs/company/add2.png" alt="OpenText" height="30">
                            <img src="./img/jobs/company/add3.png" alt="Capgemini" height="30">
                            <img src="./img/jobs/company/add4.png" alt="Virtusa" height="30">
                        </div>
                    </div>

                    <!-- Second Box -->
                    <div class="box">
                        <div class="fastforward-title">
                            <span>JobSeek</span> FASTFORWARD <br>
                            <small style="color:#666;">Speed Up Your Career</small>
                        </div>
                        <p><strong>Get 3X more profile views from recruiters</strong></p>
                        <p>Increase your chances of callback with JobSeek FastForward</p>
                        <a class="know-more" href="#">Know More</a>
                    </div>
                </div>


            </div>

        </div>
    </div>


    <!-- script of filter  -->
    <script>
        $(document).ready(function() {
            $('.filter-header').on('click', function() {
                const $body = $(this).next('.filter-body');
                const $icon = $(this).find('.toggle-icon');

                $body.slideToggle(200);

                const isExpanded = $icon.text() === '-';
                $icon.text(isExpanded ? '+' : '-');
            });
        });
    </script>






    <!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
    <script src="./script/jquery.js"></script>

    <?php
    include("./client/footer.php");
    ?>

</body>

</html>