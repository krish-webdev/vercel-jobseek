<html lang="en">

<head>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="./public/company.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        .company-button {
            border: none !important;
            background-color: transparent;
        }
    </style>

</head>

<body>

    <?php require("./server/db.php"); ?>
    <?php include("./client/header.php") ?>
    <?php

    $category_filter = '%';
    if (isset($_SESSION['filter']['category_filter'])) {
        // echo $_SESSION['filter']['category_filter'];
        $category_filter = ($_SESSION['filter']['category_filter'] == '') ? '%' : $_SESSION['filter']['category_filter'];
    }
    unset($_SESSION['filter']);
    ?>

    <div class="container">
        <!-- Top compnies hiring now-->
        <section class="category-carousel-section py-4">
            <div class="container-fluid">
                <h5 class="fw-bold mb-3 px-3">Top companies hiring now</h5>
                <div class="carousel-outer-wrapper px-3">
                    <div id="categoryCarousel" class="carousel slide" data-bs-ride="false">

                        <form action="./server/filter.php" method="post">
                            <div class="carousel-inner p-4 bg-light-blue rounded-4">
                                <!-- Slide 1 -->
                                <div class="carousel-item active">
                                    <div class="d-flex row justify-content-between gap-3">
                                        <div class="category-card">
                                            <button class='company-button' type='submit' name="company_filter" value='mnc'>
                                                <a class="text-decoration-none text-dark">
                                                    <h6 class="fw-bold">MNCs</h6>
                                                    2K+ Companies
                                                    <i class="bi bi-chevron-right ms-auto"></i>
                                                </a>
                                            </button>
                                        </div>
                                        <div class="category-card">
                                            <button class='company-button' type='submit' name="company_filter" value='Fintech'>
                                                <a class="text-decoration-none text-dark">
                                                    <h6 class="fw-bold">Fintech</h6>
                                                    129 Companies <i class="bi bi-chevron-right ms-auto"></i>
                                                </a>
                                            </button>
                                        </div>
                                        <div class="category-card">
                                            <button class='company-button' type='submit' name="company_filter" value='FMCG & Retail'>
                                                <a class="text-decoration-none text-dark">
                                                    <h6 class="fw-bold">FMCG & Retail</h6>
                                                    162 Companies <i class="bi bi-chevron-right ms-auto"></i>
                                                </a>
                                            </button>
                                        </div>
                                        <div class="category-card">
                                            <button class='company-button' type='submit' name="company_filter" value='Startups'>
                                                <a class="text-decoration-none text-dark">
                                                    <h6 class="fw-bold">Startups</h6>
                                                    684 Companies <i class="bi bi-chevron-right ms-auto"></i>
                                                </a>
                                            </button>
                                        </div>
                                        <div class="category-card">
                                            <button class='company-button' type='submit' name="company_filter" value='Edtech'>
                                                <a class="text-decoration-none text-dark">
                                                    <h6 class="fw-bold">Edtech</h6>
                                                    164 Companies <i class="bi bi-chevron-right ms-auto"></i>
                                                </a>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Slide 2 -->
                                <div class="carousel-item">
                                    <div class="d-flex justify-content-between gap-3">
                                        <div class="category-card">
                                            <button class='company-button' type='submit' name="company_filter" value='B2C'>
                                                <a class="text-decoration-none text-dark">
                                                    <h6 class="fw-bold">B2C</h6>
                                                    432 Companies <i class="bi bi-chevron-right ms-auto"></i>
                                                </a>
                                            </button>
                                        </div>
                                        <div class="category-card">
                                            <button class='company-button' type='submit' name="company_filter" value='Banking & Finance'>
                                                <a class="text-decoration-none text-dark ">
                                                    <h6 class="fw-bold">Banking & Finance</h6>
                                                    287 Companies <i class="bi bi-chevron-right ms-auto"></i>
                                                </a>
                                            </button>
                                        </div>
                                        <div class="category-card">
                                            <button class='company-button' type='submit' name="company_filter" value='Manufacturing'>
                                                <a class="text-decoration-none text-dark">
                                                    <h6 class="fw-bold">Manufacturing</h6>
                                                    112 Companies <i class="bi bi-chevron-right ms-auto"></i>
                                                </a>
                                            </button>
                                        </div>
                                        <div class="category-card">
                                            <button class='company-button' type='submit' name="company_filter" value='Unicorn'>
                                                <a class="text-decoration-none text-dark ">
                                                    <h6 class="fw-bold">Unicorn</h6>
                                                    98 Companies <i class="bi bi-chevron-right ms-auto"></i>
                                                </a>
                                            </button>
                                        </div>
                                        <div class="category-card">
                                            <button class='company-button' type='submit' name="company_filter" value='Healthcare'>
                                                <a class="text-decoration-none text-dark ">
                                                    <h6 class="fw-bold">Healthcare</h6>
                                                    56 Companies <i class="bi bi-chevron-right ms-auto"></i>
                                                </a>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- Carousel Controls -->
                        <button class="carousel-control-prev custom-arrow" type="button" data-bs-target="#categoryCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon custom-icon" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next custom-arrow" type="button" data-bs-target="#categoryCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon custom-icon" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!--Company card and filter-->
        <section class="company-list-section py-5">
            <div class="container-fluid">
                <div class="row">
                    <!-- Filters -->
                    <div class="col-lg-3 d-none d-lg-block">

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

                                <input type="submit" value="Apply" class="filter-btn" name="company-filter">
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

                    <!-- Company Cards Column -->
                    <div class="col-lg-9">
                        <div class="row g-3 " id="companyCardContainer">

                            <?php
                            $query = "select * from users where role='company_recruiter' AND company_category LIKE '$category_filter'";
                            $result = $conn->query($query);

                            if ($result) {
                                foreach ($result as $row) {
                                    $company_name = $row['user_name'];
                                    $company_category = $row['company_category'];
                                    $company_id = $row['user_id'];
                                    $company_logo = $row['profile_img'];

                                    $first_letter = !empty($company_name) ? strtoupper(substr($company_name, 0, 1)) : '';
                                    $colors = ['bg-pink', 'bg-purple', 'bg-blue', 'bg-orange', 'bg-red', 'bg-green', 'bg-sky'];
                                    $color_class = $colors[array_rand($colors)];

                                    $star = rand(31, 50) / 10;
                                    $review = rand(1000, 20000) / 100;

                                    echo <<<HTML
                                            <div class="col-md-6">
                                                <a href="./?company_job=true&company=$company_id" class="text-decoration-none text-dark">
                                                    <div class="company-card">
                                                        <div class="d-flex align-items-start">
                                            HTML;
                                                            echo ($company_logo=='0') 
                                                                ? "<div class='company-logo $color_class me-3'> $first_letter </div>"
                                                                : "<div class='company-logo me-3'> <img style='width: 100%; height: 100%; border: 1px solid rgba(150, 150, 150, 1); border-radius: 12px;'  src='$company_logo' alt='logo'> </div>";
                                                            
                                    echo <<<HTML
                                                            <div class="flex-grow-1">
                                                                <h6 class="fw-bold mb-1">$company_name</h6>
                                                                <p class="rating mb-1">
                                                                    <span class="text-warning">★</span> $star | $review reviews
                                                                </p>
                                                                <div class="tags">
                                                                    <span>$company_category</span>
                                                                    
                                                                </div>
                                                            </div>
                                                            <span class="arrow"><i class="bi bi-chevron-right ms-auto"></i></span>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        HTML;
                                }
                            }
                            ?>

                            <!-- company 1 -->
                            <div class="col-md-6">
                                <a href="#" class="text-decoration-none text-dark">
                                    <div class="company-card">
                                        <div class="d-flex align-items-start">
                                            <img src="./img/company/1.gif" alt="Logo" class="company-logo me-3" />
                                            <div class="flex-grow-1">
                                                <h6 class="fw-bold mb-1">Systech Solutions</h6>
                                                <p class="rating mb-1">
                                                    <span class="text-warning">★</span> 3.6 | 137 reviews
                                                </p>
                                                <div class="tags">
                                                    <span>Foreign MNC</span>
                                                    <span>IT Services & Consulting</span>
                                                </div>
                                            </div>
                                            <span class="arrow"><i class="bi bi-chevron-right ms-auto"></i></span>
                                        </div>
                                    </div>
                                </a>
                            </div>


                        </div>
                    </div>
        </section>
    </div>

    <?php include("./client/footer.php") ?>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>