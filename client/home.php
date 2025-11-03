<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Naukri Clone - Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons (needed for search icon) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <link rel="stylesheet" href="./public/home.css" />
    <!-- <link rel="stylesheet" href="./public/toast.css" /> -->
</head>

<body>

    <?php include("./server/db.php") ?>

    <?php include("./client/header.php"); ?>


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


    <!-- Hero Section with Search -->
    <!-- Include this inside your HTML body -->
    <section class="text-center py-5 bg-light">
        <div class="container">
            <!-- Heading -->
            <h1 class="fw-bold display-5">Find your dream job now</h1>
            <p class="lead text-muted mt-2">5 lakh+ jobs for you to explore</p>

            <!-- Naukri-style Search Bar -->

            <form action="./server/server.php" method="post">
                <div class="search-bar-container mx-auto mt-4 shadow-sm d-flex align-items-center px-4 py-2">
                    <i class="bi bi-search fs-5 text-muted me-2"></i>

                    <input type="text" name="job_name_search" class="form-control border-0 shadow-none placeholder-text"
                        placeholder="Job Category" />

                    <div class="vr mx-2"></div>

                    <select name="experience_search" class="form-select border-0 shadow-none placeholder-text">
                        <option selected value="">Select experience</option>
                        <option value="fresher">Fresher</option>
                        <option value="1 yrs">1 Yrs</option>
                        <option value="2 yrs">2 Yrs</option>
                        <option value="3 yrs">3 Yrs</op3tion>
                        <option value="4 yrs">4 Yrs</op3tion>
                        <option value="5 yrs">5 Yrs</op3tion>
                    </select>

                    <div class="vr mx-2"></div>

                    <select name="location_search" class="form-select border-0 shadow-none placeholder-text">
                        <option selected value="">Location</option>

                        <?php
                        $query = "select * from city";
                        $result = $conn->query($query);
                        if ($result) {

                            foreach ($result as $row) {
                                $city = $row['city'];
                                echo "<option value='$city'>$city</option>";
                            }
                        }
                        ?>

                    </select>

                    <button type="submit" name="home-search-btn" class="btn btn-primary rounded-pill px-4 ms-3 fw-semibold">Search</button>
                </div>
            </form>

        </div>
    </section>

    <!-- Banner Section -->
    <!-- Banner Section (Replaced with Image) -->
    <div class="container">
        <section class="my-5 text-center">
            <img src="./img/home/banner.png" alt="Naukri AI Banner" class="img-fluid rounded-4">
        </section>
    </div>

    <!-- Job Categories Section -->
    <section class="container my-5">
        <form action="./server/filter.php" method="post">
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <a href="./server/filter.php?salary_filter=50000" class="job-card d-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-house fs-5"></i> <span>50,000+ salary</span> <i class="bi bi-chevron-right ms-auto"></i>
                </a>
                <a href="./server/filter.php?category_filter=MNC" class="job-card d-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-buildings fs-5"></i> <span>MNC</span> <i class="bi bi-chevron-right ms-auto"></i>
                </a>
                <a href="./server/filter.php?city_filter=Mumbai" class="job-card d-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-bar-chart-line fs-5"></i> <span>Mumbai</span> <i
                        class="bi bi-chevron-right ms-auto"></i>
                </a>
                <a href="./server/filter.php?category_filter=Startups" class="job-card d-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-rocket fs-5"></i> <span>Startup</span> <i class="bi bi-chevron-right ms-auto"></i>
                </a>
                <a href="./server/filter.php?experience_filter=fresher" class="job-card d-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-mortarboard fs-5"></i> <span>Fresher</span> <i class="bi bi-chevron-right ms-auto"></i>
                </a>
                <a href="./server/filter.php?category_filter=Banking" class="job-card d-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-currency-rupee fs-5"></i> <span>Banking & Finance</span> <i
                        class="bi bi-chevron-right ms-auto"></i>
                </a>
                <a href="./server/filter.php?category_filter=Services" class="job-card d-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-graph-up-arrow fs-5"></i> <span>IT Services</span> <i
                        class="bi bi-chevron-right ms-auto"></i>
                </a>
                <a href="./server/filter.php?category_filter=Fintech" class="job-card d-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-megaphone fs-5"></i> <span>Fintech</span> <i class="bi bi-chevron-right ms-auto"></i>
                </a>
                <a href="./server/filter.php?experience_filter=5Yrs" class="job-card d-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-clipboard-check fs-5"></i> <span>5 Yrs+ experiance</span> <i
                        class="bi bi-chevron-right ms-auto"></i>
                </a>
                <a href="./server/filter.php?category_filter=Manufacturing" class="job-card d-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-award fs-5"></i> <span>Manufacturing</span> <i class="bi bi-chevron-right ms-auto"></i>
                </a>
                <a href="./server/filter.php?city_filter=Surat" class="job-card d-flex align-items-center gap-2 text-decoration-none">
                    <i class="bi bi-person fs-5"></i> <span>Surat</span> <i class="bi bi-chevron-right ms-auto"></i>
                </a>
            </div>
        </form>
    </section>

    <!-- Top Companies Hiring Now -->
    <section class="container" style="margin-top: 100px">
        <h3 class="fw-bold text-center mb-4">Top companies hiring now</h3>
        <div id="companyCategoryCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner px-5">

                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="d-flex justify-content-between gap-4 py-3">
                        <a href="./server/filter.php?company_category_filter=mnc" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">MNCs</h6>
                                <small>2.2k+ are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/mnc1.gif">
                                    <img src="./img/home/top compny/mnc2.gif">
                                    <img src="./img/home/top compny/mnc3.gif">
                                </div>
                            </div>
                        </a>
                        <a href="./server/filter.php?company_category_filter=unicorn" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">Unicorns</h6>
                                <small>97 are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/uni1.gif">
                                    <img src="./img/home/top compny/uni2.gif">
                                    <img src="./img/home/top compny/uni3.gif">
                                </div>
                            </div>
                        </a>
                        <a href="./server/filter.php?company_category_filter=b2c" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">B2C</h6>
                                <small>2.4k+ are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/b2c1.gif">
                                    <img src="./img/home/top compny/b2c2.gif">
                                    <img src="./img/home/top compny/b2c3.gif">
                                </div>
                            </div>
                        </a>
                        <a href="./server/filter.php?company_category_filter=%fmcg%" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">FMCG & Retail</h6>
                                <small>167 are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/fmcg1.gif">
                                    <img src="./img/home/top compny/fmcg2.gif">
                                    <img src="./img/home/top compny/fmcg3.gif">
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="d-flex justify-content-between gap-4 py-3">
                        <a href="./server/filter.php?company_category_filter=Healthcare" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">Healthcare</h6>
                                <small>623 are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/health1.gif">
                                    <img src="./img/home/top compny/health2.gif">
                                    <img src="./img/home/top compny/health3.gif">
                                </div>
                            </div>
                        </a>
                        <a href="./server/filter.php?company_category_filter=%Services%" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">IT Services & Consulting</h6>
                                <small>2k+ are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/med1.gif">
                                    <img src="./img/home/top compny/med2.gif">
                                    <img src="./img/home/top compny/med3.gif">
                                </div>
                            </div>
                        </a>
                        <a href="./server/filter.php?company_category_filter=Startups" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">Startups</h6>
                                <small>1.8k+ are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/food1.gif">
                                    <img src="./img/home/top compny/food2.gif">
                                    <img src="./img/home/top compny/food3.gif">
                                </div>
                            </div>
                        </a>
                        <a href="./server/filter.php?company_category_filter=Manufacturing" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">Manufacturing</h6>
                                <small>2.5k+ are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/game1.gif">
                                    <img src="./img/home/top compny/game2.gif">
                                    <img src="./img/home/top compny/game3.gif">
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <!--slide 3-->
                <div class="carousel-item">
                    <div class="d-flex justify-content-between gap-4 py-3">
                        <a href="./server/filter.php?company_category_filter=fintech" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">Fintech</h6>
                                <small>125 are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/fin1.gif">
                                    <img src="./img/home/top compny/fin2.png">
                                    <img src="./img/home/top compny/fin3.gif">
                                </div>
                            </div>
                        </a>
                        <a href="./server/filter.php?company_category_filter=edtech" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">EdTech</h6>
                                <small>160 are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/edtech1.gif">
                                    <img src="./img/home/top compny/edtech2.gif">
                                    <img src="./img/home/top compny/edtech3.gif">
                                </div>
                            </div>
                        </a>
                        <a href="./server/filter.php?company_category_filter=banking%" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">Banking & Finance</h6>
                                <small>400 are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/bank1.gif">
                                    <img src="./img/home/top compny/bank2.gif">
                                    <img src="./img/home/top compny/bank3.gif">
                                </div>
                            </div>
                        </a>
                        <a href="./server/filter.php?company_category_filter=startups" style="text-decoration: none;color: #212529">
                            <div class="category-card text-center p-3">
                                <h6 class="category-title">Startups</h6>
                                <small>623 are actively hiring</small>
                                <div class="logo-list">
                                    <img src="./img/home/top compny/start1.gif">
                                    <img src="./img/home/top compny/start2.gif">
                                    <img src="./img/home/top compny/start3.gif">
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

            </div>

            <!-- Left/Right Buttons -->
            <button class="carousel-control-prev custom-carousel-btn" type="button"
                data-bs-target="#companyCategoryCarousel" data-bs-slide="prev">
                <span class="carousel-control-icon bi bi-chevron-left"></span>
            </button>
            <button class="carousel-control-next custom-carousel-btn" type="button"
                data-bs-target="#companyCategoryCarousel" data-bs-slide="next">
                <span class="carousel-control-icon bi bi-chevron-right"></span>
            </button>
        </div>

    </section>

    <!-- Featured Companies Section -->
    <section class="container position-relative" style="margin-top: 100px">
        <h3 class="fw-bold text-center mb-4">Featured companies actively hiring</h3>
        <h6 class="fw-bold text-center mb-4">Recent job for apply</h6>

        <div id="featuredCompaniesCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">

                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="row g-4 justify-content-center">

                        <?php
                        $query = "select h.*, u.profile_img from hiring h JOIN users u ON h.user_id = u.user_id ORDER BY date DESC LIMIT 4 OFFSET 0";
                        $result = $conn->query($query);

                        if ($result) {
                            foreach ($result as $row) {
                                $hiring_id = $row['hiring_id'];
                                $company_name = ucwords($row['company_name']);
                                $job_title = ucwords($row['job_title']);
                                $company_logo = $row['profile_img'];
                                $first_letter = !empty($company_name) ? strtoupper(substr($company_name, 0, 1)) : '';
                                $colors = ['bg-pink', 'bg-purple', 'bg-blue', 'bg-orange', 'bg-red', 'bg-green', 'bg-sky'];
                                $color_class = $colors[array_rand($colors)];

                                $star = rand(31, 50) / 10;
                                $review = rand(1000, 20000) / 100;

                                echo <<<HTML
                                        <div class="col-md-3 col-sm-6 py-2">
                                            <div class="featured-card text-center shadow-hover p-4 rounded-4 h-100">
                                        HTML;        
                                                echo ($company_logo=='0')
                                                    ? "<div class='company-logo-lg {$color_class}'>$first_letter</div>"
                                                    : "<div class='company-logo-lg '><img class='home-company-logo' src='$company_logo' alt='logo'></div>";
                                echo <<<HTML
                                                <h6 class="fw-bold mb-2 mt-3">$company_name</h6>
                                                <p><i class="bi bi-star-fill text-warning me-1"></i>$star | $review K+ reviews</p>
                                                <p class="text-muted small mb-3">$job_title</p>
                                                <a href="./?apply=true&job=$hiring_id" class="btn btn-light-blue mt-auto">View this job</a>
                                            </div>
                                        </div>
                                    HTML;
                            }
                        }
                        ?>

                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="row g-4 justify-content-center">

                        <?php
                        $query = "select h.*, u.profile_img from hiring h JOIN users u ON h.user_id = u.user_id ORDER BY date DESC LIMIT 4 OFFSET 4";
                        $result = $conn->query($query);

                        if ($result) {
                            foreach ($result as $row) {
                                $hiring_id = $row['hiring_id'];
                                $company_name = ucwords($row['company_name']);
                                $job_title = ucwords($row['job_title']);

                                $company_logo = $row['profile_img'];
                                $first_letter = !empty($company_name) ? strtoupper(substr($company_name, 0, 1)) : '';
                                $colors = ['bg-pink', 'bg-purple', 'bg-blue', 'bg-orange', 'bg-red', 'bg-green', 'bg-sky'];
                                $color_class = $colors[array_rand($colors)];

                                $star = rand(31, 50) / 10;
                                $review = rand(1000, 20000) / 100;

                                echo <<<HTML
                                        <div class="col-md-3 col-sm-6 py-2">
                                            <div class="featured-card text-center shadow-hover p-4 rounded-4 h-100">
                                        HTML;        
                                                echo ($company_logo=='0')
                                                    ? "<div class='company-logo-lg {$color_class}'>$first_letter</div>"
                                                    : "<div class='company-logo-lg '><img class='home-company-logo' src='$company_logo' alt='logo'></div>";
                                echo <<<HTML
                                                <h6 class="fw-bold mb-2 mt-3">$company_name</h6>
                                                <p><i class="bi bi-star-fill text-warning me-1"></i>$star | $review K+ reviews</p>
                                                <p class="text-muted small mb-3">$job_title</p>
                                                <a href="./?apply=true&job=$hiring_id" class="btn btn-light-blue mt-auto">View this job</a>
                                            </div>
                                        </div>
                                    HTML;
                            }
                        }
                        ?>

                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="carousel-item">
                    <div class="row g-4 justify-content-center">

                        <?php
                        $query = "select h.*, u.profile_img from hiring h JOIN users u ON h.user_id = u.user_id ORDER BY date DESC LIMIT 4 OFFSET 8";
                        $result = $conn->query($query);

                        if ($result) {
                            foreach ($result as $row) {
                                $hiring_id = $row['hiring_id'];
                                $company_name = ucwords($row['company_name']);
                                $job_title = ucwords($row['job_title']);

                                $company_logo = $row['profile_img'];
                                $first_letter = !empty($company_name) ? strtoupper(substr($company_name, 0, 1)) : '';
                                $colors = ['bg-pink', 'bg-purple', 'bg-blue', 'bg-orange', 'bg-red', 'bg-green', 'bg-sky'];
                                $color_class = $colors[array_rand($colors)];

                                $star = rand(31, 50) / 10;
                                $review = rand(1000, 20000) / 100;

                                echo <<<HTML
                                        <div class="col-md-3 col-sm-6 py-2">
                                            <div class="featured-card text-center shadow-hover p-4 rounded-4 h-100">
                                        HTML;        
                                                echo ($company_logo=='0')
                                                    ? "<div class='company-logo-lg {$color_class}'>$first_letter</div>"
                                                    : "<div class='company-logo-lg '><img class='home-company-logo' src='$company_logo' alt='logo'></div>";
                                echo <<<HTML
                                                <h6 class="fw-bold mb-2 mt-3">$company_name</h6>
                                                <p><i class="bi bi-star-fill text-warning me-1"></i>$star | $review K+ reviews</p>
                                                <p class="text-muted small mb-3">$job_title</p>
                                                <a href="./?apply=true&job=$hiring_id" class="btn btn-light-blue mt-auto">View this job</a>
                                            </div>
                                        </div>
                                    HTML;
                            }
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>

        <!-- Carousel Arrows -->
        <button class="carousel-control-prev custom-carousel-btn" type="button"
            data-bs-target="#featuredCompaniesCarousel" data-bs-slide="prev">
            <span class="carousel-control-icon">&lt;</span>
        </button>
        <button class="carousel-control-next custom-carousel-btn" type="button"
            data-bs-target="#featuredCompaniesCarousel" data-bs-slide="next">
            <span class="carousel-control-icon">&gt;</span>
        </button>
        </div>

        <!-- View All Companies Button -->
        <div class="text-center mt-4">
            <a href="./?jobs=true" class="blue-outline-btn">View all jobs</a>
        </div>
    </section>



    <!-- Discover Jobs by Roles Section -->
    <section class="container" style="margin-top: 100px">
        <div class="row align-items-center bg-light-orange rounded-4 p-4 g-4">
            <!-- Left Side -->
            <div class="col-md-5 text-center text-md-start">
                <img src="./img/home/role-collection-ot.png" alt="Roles" class="img-fluid mb-3" style="width:1000px;">
                <h4 class="fw-bold">Discover jobs across<br>popular roles</h4>
                <p class="text-muted">Select a role and we'll show you relevant jobs for it!</p>
            </div>

            <!-- Right Side Carousel -->
            <div class="col-md-7 position-relative">
                <div id="roleCarousel" class="carousel slide" data-bs-ride="false">
                    <div class="carousel-inner p-4 rounded-4 bg-white shadow-sm">

                        <!-- Slide 1 -->
                        <div class="carousel-item active">
                            <div class="row g-3">
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Full Stack Developer</div>
                                        <small class="text-muted">20.2K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Mobile / App Developer</div>
                                        <small class="text-muted">3.1K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Front End Developer</div>
                                        <small class="text-muted">5.2K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">DevOps Engineer</div>
                                        <small class="text-muted">3.2K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Engineering Manager</div>
                                        <small class="text-muted">1.6K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Technical Lead</div>
                                        <small class="text-muted">11K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="carousel-item">
                            <div class="row g-3">
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Automation Test Engineer</div>
                                        <small class="text-muted">3.2K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Cyber Security</div>
                                        <small class="text-muted">908 Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Technical Architect</div>
                                        <small class="text-muted">5.5K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Business Analyst</div>
                                        <small class="text-muted">4.9K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Data Scientist</div>
                                        <small class="text-muted">1.4K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Program Manager</div>
                                        <small class="text-muted">651 Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 3 -->
                        <div class="carousel-item">
                            <div class="row g-3">
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Product Manager</div>
                                        <small class="text-muted">1.3K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">UI/UX Designer</div>
                                        <small class="text-muted">1.7K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Research Analyst</div>
                                        <small class="text-muted">162 Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Branch Manager</div>
                                        <small class="text-muted">369 Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Functional Consultant</div>
                                        <small class="text-muted">5.2K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="#" class="role-card d-block p-3 rounded-3 text-decoration-none">
                                        <div class="fw-semibold">Chartered Accountant</div>
                                        <small class="text-muted">1K+ Jobs <i
                                                class="bi bi-chevron-right ms-1"></i></small>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Arrow Buttons -->
                    <button class="carousel-control-prev custom-arrow-btn prev" type="button"
                        data-bs-target="#roleCarousel" data-bs-slide="prev">
                        <span class="custom-arrow-icon bi bi-chevron-left"></span>
                    </button>
                    <button class="carousel-control-next custom-arrow-btn next" type="button"
                        data-bs-target="#roleCarousel" data-bs-slide="next">
                        <span class="custom-arrow-icon bi bi-chevron-right"></span>
                    </button>

                    <!-- Dots -->
                    <div class="carousel-indicators custom-dots mt-3">
                        <button type="button" data-bs-target="#roleCarousel" data-bs-slide-to="0" class="active"
                            aria-current="true"></button>
                        <button type="button" data-bs-target="#roleCarousel" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#roleCarousel" data-bs-slide-to="2"></button>
                    </div>
                </div>
            </div>
        </div>
    </section>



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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>