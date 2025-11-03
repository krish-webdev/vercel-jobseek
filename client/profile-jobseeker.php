<html lang="en">

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background-color: #f6f7fa;
        }

        h4 {
            font-size: 22px;
            font-weight: 700;
            color: #202124;
            /* Dark, clean font */
            margin-bottom: 4px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        p {
            font-size: 14px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #5f6368;
            margin-bottom: 4px;
        }

        p.fw-medium {
            font-weight: 600;
            color: #3c4043;
        }

        .text-muted {
            color: #5f6368 !important;
        }

        .profile-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
        }

        .progress-circle {
            position: relative;
            width: 120px;
            height: 120px;
        }

        .progress-circle svg {
            transform: rotate(-90deg);
        }

        .progress-circle text {
            font-size: 14px;
            fill: #fff;
        }

        .add-photo-circle {
            background: #5b5b5b;
            border-radius: 50%;
            width: 100px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin: 0 auto;
            position: relative;
        }

        .photo-overlay {
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px;
            color: red;
            font-weight: 600;
            box-shadow: 0 0 3px rgba(0, 0, 0, 0.1);
        }

        .verify-box {
            background: #fff2e8;
            border-radius: 20px;
            padding: 20px;
        }

        .verify-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .verify-item:last-child {
            margin-bottom: 0;
        }

        .verify-badge {
            background: #f1fff5;
            color: #00b140;
            font-size: 12px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 20px;
        }

        .add-btn {
            background: #f7593f;
            color: white;
            border-radius: 25px;
            padding: 10px 20px;
            font-weight: 600;
            border: none;
            width: 100%;
            margin-top: 15px;
        }

        .profile-line {
            display: flex;
            align-items: center;
            font-size: 14px;
            color: #3c4043;
            gap: 8px;
            /* spacing between items */
            margin: 0;
        }

        .profile-line .icon,
        .profile-line .verified-icon {
            width: 16px;
            height: 16px;
        }

        .apply-link {
            background-color: #f9f9fb;
            border-bottom: none;
            cursor: pointer;
            border-bottom: 1px solid #dee2e6;
        }

        .apply-link:hover {
            background-color: #f1f1f5;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
            border-bottom: none;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .card {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            border: none !important;
        }

        .skill-tag {
            padding: 6px 14px;
            border: 1px solid #dcdfe3;
            border-radius: 20px;
            background-color: #ffffff;
            color: #3c4043;
            font-size: 14px;
            font-weight: 500;
            display: inline-block;
        }

        /* css for resume box */

        .resume-section {
            background-color: #ffffff;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin: auto;
        }

        .resume-section h2 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #202124;
        }

        .resume-section p {
            color: #5f6368;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .upload-box {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            text-align: center;
            padding: 30px 20px;
            margin-bottom: 20px;
        }

        .upload-box-input {
            background-color: transparent;
            border: 1px solid #3b82f6;
            color: #3b82f6;
            padding: 10px 20px;
            border-radius: 9999px;
            font-weight: 600;
            cursor: pointer;
        }

        .upload-box span {
            display: block;
            color: #6b7280;
            margin-top: 10px;
            font-size: 13px;
        }

        .builder-box {
            background-color: #e8f1fd;
            padding: 15px 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .builder-box img {
            width: 80px;
        }

        .builder-box .content {
            flex-grow: 1;
        }

        .builder-box strong {
            display: block;
            color: #202124;
            margin-bottom: 4px;
        }

        .builder-box small {
            color: #5f6368;
        }

        .builder-box a {
            margin-left: auto;
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-close:hover {
            color: #000;
            background-color: transparent;
            opacity: 0.75;
        }

        .alert-dismissible .btn-close {
            position: absolute;
            top: 0;
            right: 0;
            z-index: 2;
            padding: 0 1rem;
        }

        .delete-btn {
            padding: 10px 24px;
            border: none;
            border-radius: 999px;
            background-color: #f26722;
            color: white;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
            border: 2px solid #f26722;
        }

        .delete-btn:hover {
            border: 2px solid #f26722;
            background: transparent;
            color: #f26722;
        }

        .profile-img {
            border-radius: 300px;
            width: 100px;
            height: 100px;
        }

        .profile-click {
            cursor: pointer;
        }
    </style>
</head>

<body>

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
    $user_id = $_SESSION['user']['user_id'];   

    include("./server/db.php");
    $query = "select * from users where user_id='$user_id'";
    $result = $conn->query($query);
    $profile_img = '0';
    if ($result) {
        foreach ($result as $row) {
            $user_name = $row['user_name'];
            $email = $row['email'];
            $mobile = $row['mobile'];
            $city = $row['city'];
            $gender = $row['gender'];
            $password = $row['password'];
            $birth_date = $row['birth_date'];
            $profile_img = $row['profile_img'];
        }
    }
    
    $query_job = "select * from job_seeker where user_id=$user_id";
    $result_job = $conn->query($query_job);
    if ($result_job) {
        foreach ($result_job as $row) {
            $bachelor_degree = $row['bachelor_degree'];
            $bachelor_degree_college = $row['bachelor_degree_college'];
            $bachelor_degree_percentage = $row['bachelor_degree_percentage'];
            $bachelor_degree_year = $row['bachelor_degree_year'];
            $master_degree = $row['master_degree'];
            $master_degree_college = $row['master_degree_college'];
            $master_degree_percentage = $row['master_degree_percentage'];
            $master_degree_year = $row['master_degree_year'];
            $skill1 = $row['skill1'];
            $skill2 = $row['skill2'];
            $skill3 = $row['skill3'];
            $skill4 = $row['skill4'];
            $skill5 = $row['skill5'];
            $language1 = $row['language1'];
            $language2 = $row['language2'];
            $language3 = $row['language3'];
            $language1_know = $row['language1_know'];
            $language2_know = $row['language2_know'];
            $language3_know = $row['language3_know'];
        }
    }
    ?>
    <?php
    include("./client/header.php");
    ?>

    <div class="container my-5">

        <div class="row profile-card align-items-center">
            <!-- Left: Profile + Info -->
            <div class="col-md-8 d-flex align-items-center">
                <div class="progress-circle me-4">
                    <div class="add-photo-circle">
                        <a class="profile-click" data-bs-toggle="modal" data-bs-target="#profileModal">
                            <?php                     
                            echo ($profile_img == '0') ? '<img src="./img/profile/profile.svg" alt="">' : "<img class='profile-img' src='$profile_img' alt='profile' >"
                            ?>
                        </a>
                    </div>
                </div>
                <div>
                    <a href="#" style="text-decoration: none;" title="Edit your profile" data-bs-toggle="modal" data-bs-target="#editProfile">
                        <h4 class="mb-1"> <?php echo ucfirst($user_name) ?> <img src="./img/profile/edit.svg" alt="Edit Icon"></h4>
                    </a>
                    <?php
                    if (!empty($master_degree)) {
                    ?>
                        <p class="mb-1 fw-medium text-secondary"><?php echo $master_degree ?></p>
                        <p class="text-muted mb-2"><?php echo $master_degree_college ?></p>
                    <?php } elseif (!empty($bachelor_degree)) { ?>
                        <p class="mb-1 fw-medium text-secondary"><?php echo $bachelor_degree ?></p>
                        <p class="text-muted mb-2"><?php echo $bachelor_degree_college ?></p>
                    <?php } ?>

                    <div class="row">
                        <div class="col-sm-6">
                            <p class="profile-line">
                                <img src="./img/profile/location.svg" alt="Location Icon" class="icon">
                                <?php echo ucfirst($city) ?>
                            </p>
                            <p class="profile-line">
                                <img src="./img/profile/gender.svg" alt="Gender Icon" class="icon">
                                <?php echo ucfirst($gender) ?>
                            </p>
                            <?php
                            if ($birth_date != "") {
                            ?>
                                <a href="#" style="text-decoration: none;" data-bs-toggle="modal" data-bs-target="#editBirthDate">
                                    <p class="profile-line">
                                        <img src="./img/profile/birth.svg" alt="Birth Icon" class="icon">
                                        <?php echo $birth_date ?>
                                        <img src="./img/profile/edit.svg" alt="edit">
                                    </p>
                                </a>
                            <?php } ?>
                            <?php
                            if ($birth_date == "") {
                            ?>
                                <a href="#" style="text-decoration: none;" data-bs-toggle="modal" data-bs-target="#editBirthDate">
                                    <p class="profile-line">
                                        <img src="./img/profile/birth.svg" alt="Birth Icon" class="icon">
                                        Add Birth Date
                                        <img src="./img/profile/edit.svg" alt="edit">
                                    </p>
                                </a>
                            <?php } ?>
                        </div>
                        <div class="col-sm-6">
                            <p class="profile-line">
                                <img src="./img/profile/call.svg" alt="Call Icon" class="icon">
                                <?php echo $mobile ?>
                                <img src="./img/profile/true.svg" alt="Verified Icon" class="verified-icon">
                            </p>
                            <p class="profile-line">
                                <img src="./img/profile/mail.svg" alt="Mail Icon" class="icon">
                                <?php echo $email ?>
                                <img src="./img/profile/true.svg" alt="Verified Icon" class="verified-icon">
                            </p>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Verification Box -->
            <div class="col-md-4">
                <div class="card shadow-sm rounded-4 p-3" style="background-color: #f9f9fb;">
                    <a href="#" class="text-decoration-none">
                        <div class="apply-link d-flex justify-content-between align-items-center px-3 py-3">
                            <span class="fw-bold text-dark">Applies</span>
                            <span class="text-muted" style="font-size: 1.2rem;">›</span>
                        </div>
                    </a>

                    <div class="row text-center">
                        <div class="col border-end">
                            <h4 class="mb-0 fw-semibold">1</h4>
                            <small class="text-muted">Applies</small>
                        </div>
                        <div class="col">
                            <h4 class="mb-0 fw-semibold">0</h4>
                            <small class="text-muted">Application update</small>
                        </div>
                    </div>
                </div>

            </div>


        </div>


        <div class="row mt-4">
            <div class="col-2 px-0">
                <div class="card py-4 ps-4" style="border-radius: 16px; border: 1px solid #e6e6e6;">
                    <h6 class="fw-bold mb-3">Quick links</h6>

                    <div class="mb-2">
                        <a href="#" class="text-dark text-decoration-none">Preference</a>
                    </div>
                    <div class="mb-2">
                        <a href="#" class="text-dark text-decoration-none" onclick="document.getElementById('education-section').scrollIntoView({ behavior: 'smooth' });">Education</a>
                    </div>
                    <div class="mb-2">
                        <a href="#" class="text-dark text-decoration-none" onclick="document.getElementById('key-skills-section').scrollIntoView({ behavior: 'smooth' });">Key skills</a>
                    </div>
                    <div class="mb-2">
                        <a href="#" class="text-dark text-decoration-none" onclick="document.getElementById('language-section').scrollIntoView({ behavior: 'smooth' });">Languages</a>
                    </div>
                    <div class="mb-2">
                        <a href="#" class="text-dark text-decoration-none">Internships</a>
                    </div>
                    <div class="mb-2">
                        <a href="#" class="text-dark text-decoration-none">Projects</a>
                    </div>
                    <div class="mb-2">
                        <a href="#" class="text-dark text-decoration-none">Profile summary</a>
                    </div>
                    <div class="mb-2">
                        <a href="#" class="text-dark text-decoration-none">Accomplishments</a>
                    </div>
                    <div>
                        <a href="#" class="text-dark text-decoration-none" onclick="document.getElementById('resume-section').scrollIntoView({ behavior: 'smooth' });">Resume</a>
                    </div>
                </div>

            </div>

            <div class="col-10 ps-4 pe-0">

                <div class="card p-4 mb-4 shadow-sm rounded-4" id="education-section">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="fw-bold mb-0">Education</h5>
                        <a href="#" class="text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#editEducation" style="text-decoration: none;">Change</a>
                    </div>

                    <div>
                        <div class="mb-2">
                            <p class="text-primary fw-semibold d-block mb-1"><?php echo ($bachelor_degree == "") ? "<a href='#' data-bs-toggle='modal' data-bs-target='#editEducation' style='text-decoration:none'>Add Bachelor Degree</a>" : $bachelor_degree; ?></p>
                            <?php
                            if (!empty($bachelor_degree)) {
                            ?>
                                <p class="fw-semibold d-block mb-1"><?php echo ($bachelor_degree_college == "") ? "Add Bachelor Degree College" : ucwords($bachelor_degree_college); ?></p>
                                <p class="text-muted"><?php echo ($bachelor_degree_percentage == "") ? "Add Scored Percentage" : "Percentage : $bachelor_degree_percentage"; ?>, <?php echo ($bachelor_degree_year == "") ? "Add Passed out in Passing Year" : "Graduating in $bachelor_degree_year"; ?></p>
                            <?php } ?>
                        </div>

                        <div>
                            <p class="text-primary fw-semibold d-block mb-1"><?php echo ($master_degree == "") ? "<a href='#' data-bs-toggle='modal' data-bs-target='#editEducation' style='text-decoration:none'>Add Master Degree</a>" : $master_degree; ?></p>
                            <?php
                            if (!empty($master_degree)) {
                            ?>
                                <p class="fw-semibold d-block mb-1"><?php echo ($master_degree_college == "") ? "Add master Degree College" : ucwords($master_degree_college) ?></p>
                                <p class="text-muted"><?php echo ($master_degree_percentage == "") ? "Add Scored Percentage" : "Percentage : $master_degree_percentage"; ?>, <?php echo ($master_degree_year == "") ? "Add Passed out in Passing Year" : "Graduating in $master_degree_year"; ?></p>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <div class="card p-4 mb-4 shadow-sm rounded-4 border-0" id="key-skills-section">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Key skills</h5>
                        <a href="#" class="text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#editKeySkill" style="text-decoration: none;">Change</a>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <?php
                        echo (empty($skill1)) ? '<span class="skill-tag">Add Skill 1</span>' : "<span class='skill-tag'>" . ucwords($skill1) . "</span>";
                        echo (empty($skill2)) ? '<span class="skill-tag">Add Skill 2</span>' : "<span class='skill-tag'>" . ucwords($skill2) . "</span>";
                        echo (empty($skill3)) ? '<span class="skill-tag">Add Skill 3</span>' : "<span class='skill-tag'>" . ucwords($skill3) . "</span>";
                        echo (empty($skill4)) ? '<span class="skill-tag">Add Skill 4</span>' : "<span class='skill-tag'>" . ucwords($skill4) . "</span>";
                        echo (empty($skill5)) ? '<span class="skill-tag">Add Skill 5</span>' : "<span class='skill-tag'>" . ucwords($skill5) . "</span>";
                        ?>
                    </div>
                </div>

                <div class="card p-4 mb-4 shadow-sm rounded-4 border-0" id="language-section">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="fw-bold mb-0">Languages</h5>
                        <a href="#" class="text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#editLanguage" style="text-decoration: none;">Add</a>
                    </div>

                    <div class="mb-3">
                        <?php
                        echo (empty($language1)) ? '<p class="mb-1 fw-bold text-dark"> <a href="#" data-bs-toggle="modal" data-bs-target="#editLanguage" class="text-dark" style="text-decoration:none"> Add Language 1 </a> </p>' : "<p class='mb-1 fw-bold text-primary'>" . ucfirst($language1) . "</p>";
                        ?>
                        <?php
                        if (!empty($language1)) echo "<p class='text-muted'>$language1_know</p>";
                        ?>
                    </div>

                    <div class="mb-3">
                        <?php
                        echo (empty($language2)) ? '<p class="mb-1 fw-bold text-dark"> <a href="#" data-bs-toggle="modal" data-bs-target="#editLanguage" class="text-dark" style="text-decoration:none"> Add Language 2 </a> </p>' : "<p class='mb-1 fw-bold text-primary'>" . ucfirst($language2) . "</p>";
                        ?>
                        <?php
                        if (!empty($language2)) echo "<p class='text-muted'>$language2_know</p>";
                        ?>
                    </div>

                    <div>
                        <?php
                        echo (empty($language3)) ? '<p class="mb-1 fw-bold text-dark"> <a href="#" data-bs-toggle="modal" data-bs-target="#editLanguage" class="text-dark" style="text-decoration:none"> Add Language 2 </a> </p>' : "<p class='mb-1 fw-bold text-primary'>" . ucfirst($language3) . "</p>";
                        ?>
                        <?php
                        if (!empty($language3)) echo "<p class='text-muted'>$language3_know</p>";
                        ?>
                    </div>
                </div>

                <!-- <div class="card p-4 mb-4 shadow-sm rounded-4 border-0">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="fw-bold mb-0">Profile Summary</h5>
                        <a href="#" class="text-primary fw-semibold">Add</a>
                    </div>

                    <p class="text-muted mb-0">
                        Your Profile Summary should mention the highlights of your career and education, what your
                        professional interests are,
                        and what kind of a career you are looking for. Write a meaningful summary of more than 50
                        characters.
                    </p>
                </div> -->

                <div class="resume-section" id="resume-section">
                    <h2>Resume</h2>
                    <p>Your resume is the first impression you make on potential employers. Craft it carefully to secure
                        your desired job or internship.</p>

                    <div class="upload-box">
                        <div>
                            <form id="resumeForm" action="./server/server.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="user_id" value="<?= $_SESSION['user']['user_id'] ?>">
                                <label for="resume" class="upload-box-input">Upload resume</label>
                                <input type="file" accept=".pdf, .doc, .docx, .rtf" name="resume-file" id="resume" style="display: none;">
                            </form>
                        </div>
                        <span>Supported formats: doc, docx, rtf, pdf</span>

                        <script>
                            $(document).ready(function () {
                                $('#resume').on('change', function () {
                                var file = this.files[0];
                                var maxSize = 2 * 1024 * 1024; // 2MB in bytes

                                if (file) {
                                    if (file.size > maxSize) {
                                    alert('File size exceeds 2MB. Please choose a smaller file.');
                                    $(this).val(''); // Clear file input
                                    } else {
                                    $('#resumeForm').submit(); // Submit the form
                                    }
                                }
                                });
                            });
                        </script>

                    </div>

                    <div class="builder-box">
                        <img src="./img/profile/resume.svg" alt="Resume Icon">
                        <div class="content">
                            <strong>Don't have a resume yet?</strong>
                            <small>Create a job-winning resume with our simple resume builder</small>
                        </div>
                        <a href="#">Create resume</a>
                    </div>
                </div>

                <div class="p-4" id="test">
                    <a href='./server/server.php?logout=true' name="logout" class="register-btn" style="text-decoration: none;">Logout</a>
                    <a href='./server/server.php?delete_account=true' name="delete_account" class="delete-btn" style="text-decoration: none;">Delete</a>
                </div>

            </div>
        </div>
    </div>





    <!-- The Modal for edit profile -->
    <div class="modal" id="editProfile">
        <div class="modal-dialog">
            <div class="modal-content">
                <link rel="stylesheet" href="./public/register.css">

                <form action="./server/server.php" method="post">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Edit Profile</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body">
                        <input type="hidden" name="user_id" value="<?php echo $user_id ?>">
                        <div class="form-group">
                            <label for="username">User Name </label>
                            <input type="text" id="username" name="user_name" value="<?php echo $user_name ?>" placeholder="Change Your User Name" />
                        </div>

                        <div class="form-group">
                            <label for="city">City </label>
                            <select name="city" id="city">
                                <option value='<?php echo $city ?>'><?php echo $city ?></option>
                                <?php
                                include("./server/db.php");
                                $query = "select * from city order by city ASC";
                                $result = $conn->query($query);
                                if ($result) {
                                    foreach ($result as $row) {
                                        $city = $row['city'];
                                        echo "<option value='$city'>$city</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <?php
                            if ($gender == "male") {
                                echo <<<HTML
                                        <label>Select Gender </label>
                                        <div class="custom-radio-group" id="gender-box">
                                            <label class="custom-radio">
                                                <input type="radio" name="gender" value="male" checked>
                                                <span class="radio-btn"></span>
                                                <span class="label-text">Male</span>
                                            </label>
                                            <label class="custom-radio">
                                                <input type="radio" name="gender" value="female">
                                                <span class="radio-btn"></span>
                                                <span class="label-text">Female</span>
                                            </label>
                                        </div>
                                    HTML;
                            } elseif ($gender == "female") {
                                echo <<<HTML
                                        <label>Select Gender </label>
                                        <div class="custom-radio-group" id="gender-box">
                                            <label class="custom-radio">
                                                <input type="radio" name="gender" value="male">
                                                <span class="radio-btn"></span>
                                                <span class="label-text">Male</span>
                                            </label>
                                            <label class="custom-radio">
                                                <input type="radio" name="gender" value="female" checked>
                                                <span class="radio-btn"></span>
                                                <span class="label-text">Female</span>
                                            </label>
                                        </div>
                                    HTML;
                            }
                            ?>
                        </div>

                        <?php
                        if ($birth_date != "") {
                        ?>
                            <div class="form-group">
                                <label for="birth_date">Birth Date </label>
                                <input type="date" id="birth_date" name="birth_date" value="<?php echo $birth_date ?>" placeholder="Add Your Birth Date" />
                            </div>
                        <?php } else { ?>
                            <div class="form-group">
                                <label for="birth_date">Birth Date </label>
                                <input type="date" id="birth_date" name="birth_date" placeholder="Add Your Birth Date" />
                            </div>
                        <?php } ?>

                        <div class="form-group">
                            <label for="password">Password </label>
                            <input type="password" id="password" name="password" value="" placeholder="(Minimum 6 characters)" />
                            <small class="form-text text-muted">Leave blank if you don't want to change the password.</small>
                        </div>
                    </div>

                    <!-- Modal footer -->
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" name="editProfile">Edit Profile</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>

            </div>
        </div>
    </div>


    <!-- the model for birth add  -->
    <div class="modal" id="editBirthDate">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Change Birth Date</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="./server/server.php" method="post">
                    <!-- Modal body -->
                    <div class="modal-body">
                        <input type="hidden" name="user_id" value="<?php echo $user_id ?>">
                        <?php
                        if ($birth_date != "") {
                        ?>
                            <div class="form-group">
                                <label for="birth_date">Birth Date </label>
                                <input type="date" id="birth_date" name="birth_date" value="<?php echo $birth_date ?>" placeholder="Add Your Birth Date" />
                            </div>
                        <?php } else { ?>
                            <div class="form-group">
                                <label for="birth_date">Birth Date </label>
                                <input type="date" id="birth_date" name="birth_date" placeholder="Add Your Birth Date" />
                            </div>
                        <?php } ?>
                    </div>

                    <!-- Modal footer -->
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" name="editBirthDate" data-bs-dismiss="modal">Change BOD</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>

            </div>
        </div>
    </div>


    <!-- the model for education add  -->
    <div class="modal" id="editEducation">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Change Education Information</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="./server/server.php" method="post">
                    <!-- Modal body -->
                    <div class="modal-body">
                        <input type="hidden" name="user_id" value="<?php echo $user_id ?>">

                        <div class="form-group">

                            <!-- bachelor degree -->
                            <label for="bachelor_degree">Bachelor Degree </label>
                            <select name="bachelor_degree" id="bachelor_degree">
                                <?php

                                echo ($bachelor_degree == "") ? "<option value=''>Select Your Degree</option>" : "<option value='$bachelor_degree'>$bachelor_degree</option>";

                                include("./server/db.php");
                                $query = "select * from bachelor_degree";
                                $result = $conn->query($query);
                                if ($result) {
                                    foreach ($result as $row) {
                                        $bachelor_degree = $row['degree'];
                                        echo "<option value='$bachelor_degree'>$bachelor_degree</option>";
                                    }
                                }
                                ?>
                            </select>

                            <!-- bachelor degree college  -->
                            <div class="form-group">
                                <label for="bachelor_degree_college">Bachelor Degree College </label>
                                <?php
                                echo (empty($bachelor_degree_college))
                                    ? '<input type="text" id="bachelor_degree_college" name="bachelor_degree_college" placeholder="Add Your Bachelor Degree College" />'
                                    : '<input type="text" id="bachelor_degree_college" name="bachelor_degree_college" value="' . ucwords($bachelor_degree_college) . '" />';
                                ?>
                            </div>

                            <!-- bachelor degree percentage  -->
                            <label for="bachelor_degree_percentage">Bachelor Degree Percentage</label>
                            <?php
                            echo (empty($bachelor_degree_percentage))
                                ? '<input type="text" id="bachelor_degree_percentage" name="bachelor_degree_percentage" placeholder="Add Your Master Degree Percentage" />'
                                : '<input type="text" id="bachelor_degree_percentage" name="bachelor_degree_percentage" value="' . $bachelor_degree_percentage . '" />';
                            ?>

                            <!-- bachelor degree compalate year  -->
                            <label for="bachelor_degree_year">Bachelor Degree Compalate Year</label>
                            <select name="bachelor_degree_year" id="bachelor_degree_year">
                                <?php

                                echo ($bachelor_degree_year == "") ? "<option value=''>Select Your Degree Year</option>" : "<option value='$bachelor_degree_year'>$bachelor_degree_year</option>";

                                include("./server/db.php");
                                $query = "select * from year";
                                $result = $conn->query($query);
                                if ($result) {
                                    foreach ($result as $row) {
                                        $bachelor_degree_year = $row['year'];
                                        echo "<option value='$bachelor_degree_year'>$bachelor_degree_year</option>";
                                    }
                                }
                                ?>
                            </select>

                            <!-- master degree  -->
                            <label for="master_degree">Master Degree </label>
                            <select name="master_degree" id="master_degree">
                                <?php

                                echo ($master_degree == "") ? "<option value=''>Select Your Degree</option>" : "<option value='$master_degree'>$master_degree</option>";

                                include("./server/db.php");
                                $query = "select * from master_degree";
                                $result = $conn->query($query);
                                if ($result) {
                                    foreach ($result as $row) {
                                        $master_degree = $row['degree'];
                                        echo "<option value='$master_degree'>$master_degree</option>";
                                    }
                                }
                                ?>
                            </select>

                            <!-- master degree college  -->
                            <div class="form-group">
                                <label for="master_degree_college">Master Degree College </label>
                                <?php
                                echo (empty($master_degree_college))
                                    ? '<input type="text" id="master_degree_college" name="master_degree_college" placeholder="Add Your Master Degree College" />'
                                    : '<input type="text" id="master_degree_college" name="master_degree_college" value="' . ucwords($master_degree_college) . '" />';
                                ?>
                            </div>

                            <!-- master degree percentage  -->
                            <label for="master_degree_percentage">master Degree Percentage</label>
                            <?php
                            echo (empty($master_degree_percentage))
                                ? '<input type="text" id="master_degree_percentage" name="master_degree_percentage" placeholder="Add Your Master Degree Percentage" />'
                                : '<input type="text" id="master_degree_percentage" name="master_degree_percentage" value="' . $master_degree_percentage . '" />';
                            ?>

                            <!-- master degree Compalate yaer  -->
                            <label for="master_degree_year">master Degree Compalate Year</label>
                            <select name="master_degree_year" id="master_degree_year">
                                <?php

                                echo ($master_degree_year == "") ? "<option value=''>Select Your Degree Year</option>" : "<option value='$master_degree_year'>$master_degree_year</option>";

                                include("./server/db.php");
                                $query = "select * from year";
                                $result = $conn->query($query);
                                if ($result) {
                                    foreach ($result as $row) {
                                        $master_degree_year = $row['year'];
                                        echo "<option value='$master_degree_year'>$master_degree_year</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>


                    </div>

                    <!-- Modal footer -->
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" name="editEducation" data-bs-dismiss="modal">Change Education</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>

            </div>
        </div>
    </div>


    <!-- the model for key skill add  -->
    <div class="modal" id="editKeySkill">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Change Your Skills</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="./server/server.php" method="post">
                    <!-- Modal body -->
                    <div class="modal-body">
                        <input type="hidden" name="user_id" value="<?php echo $user_id ?>">

                        <div class="form-group">
                            <label for="skill1">Add You Skills</label>
                            <!-- <input type="text" id="skill1" name="skill1" placeholder="Add Your Skill 1" />
                            <input type="text" id="skill2" name="skill2" placeholder="Add Your Skill 2" />
                            <input type="text" id="skill3" name="skill3" placeholder="Add Your Skill 3" />
                            <input type="text" id="skill4" name="skill4" placeholder="Add Your Skill 4" />
                            <input type="text" id="skill5" name="skill5" placeholder="Add Your Skill 5" /> -->
                            <?php
                            echo (empty($skill1)) ? '<input type="text" id="skill1" name="skill1" placeholder="Add Your Skill 1" />' : '<input type="text" id="skill1" name="skill1" value="' . ucwords($skill1) . '" />';
                            echo (empty($skill2)) ? '<input type="text" id="skill2" name="skill2" placeholder="Add Your Skill 2" />' : '<input type="text" id="skill2" name="skill2" value="' . ucwords($skill2) . '" />';
                            echo (empty($skill3)) ? '<input type="text" id="skill3" name="skill3" placeholder="Add Your Skill 3" />' : '<input type="text" id="skill3" name="skill3" value="' . ucwords($skill3) . '" />';
                            echo (empty($skill4)) ? '<input type="text" id="skill4" name="skill4" placeholder="Add Your Skill 4" />' : '<input type="text" id="skill4" name="skill4" value="' . ucwords($skill4) . '" />';
                            echo (empty($skill5)) ? '<input type="text" id="skill5" name="skill5" placeholder="Add Your Skill 5" />' : '<input type="text" id="skill5" name="skill5" value="' . ucwords($skill5) . '" />';
                            ?>
                        </div>
                    </div>

                    <!-- Modal footer -->
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" name="editKeySkill" data-bs-dismiss="modal">Change Skills</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- the model for language add  -->
    <div class="modal" id="editLanguage">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Add Languages </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="./server/server.php" method="post">
                    <!-- Modal body -->
                    <div class="modal-body">
                        <input type="hidden" name="user_id" value="<?php echo $user_id ?>">

                        <div class="form-group">
                            <label for="language1">Language 1</label>
                            <select name="language1" id="language1">

                                <?php
                                echo (empty($language1)) ? "<option value=''>Select Language</option>" : "<option value='$language1'> $language1 </option>";
                                include("./server/db.php");
                                $query = "select * from language order by language ASC";
                                $result = $conn->query($query);
                                if ($result) {
                                    foreach ($result as $row) {
                                        $language = $row['language'];
                                        echo "<option value='$language'>$language</option>";
                                    }
                                }
                                ?>
                            </select>

                            <label for="language1_know">Language Know</label>
                            <select name="language1_know" id="language1_know">
                                <?php
                                echo ($language1_know == "Can read and write" || empty($language1_know))
                                    ? "<option value='Can read and write'>Can read and write</option>                                
                                        <option value='Can speak, read and write'>Can speak, read and write</option>"
                                    : "<option value='Can speak, read and write'>Can speak, read and write</option>                                
                                        <option value='Can read and write'>Can read and write</option>";
                                ?>
                            </select>

                            <label for="language2">Language 2 </label>
                            <select name="language2" id="language2">
                                <?php
                                echo (empty($language2)) ? "<option value=''>Select Language</option>" : "<option value='$language2'> $language2 </option>";
                                include("./server/db.php");
                                $query = "select * from language order by language ASC";
                                $result = $conn->query($query);
                                if ($result) {
                                    foreach ($result as $row) {
                                        $language = $row['language'];
                                        echo "<option value='$language'>$language</option>";
                                    }
                                }
                                ?>
                            </select>

                            <label for="language2_know">Language Know</label>
                            <select name="language2_know" id="language2_know">
                                <?php
                                echo ($language2_know == "Can read and write" || empty($language2_know))
                                    ? "<option value='Can read and write'>Can read and write</option>                                
                                        <option value='Can speak, read and write'>Can speak, read and write</option>"
                                    : "<option value='Can speak, read and write'>Can speak, read and write</option>                                
                                        <option value='Can read and write'>Can read and write</option>";
                                ?>
                            </select>

                            <label for="language3">Language 3 </label>
                            <select name="language3" id="language3">
                                <?php
                                echo (empty($language3)) ? "<option value=''>Select Language</option>" : "<option value='$language3'> $language3 </option>";
                                include("./server/db.php");
                                $query = "select * from language order by language ASC";
                                $result = $conn->query($query);
                                if ($result) {
                                    foreach ($result as $row) {
                                        $language = $row['language'];
                                        echo "<option value='$language'>$language</option>";
                                    }
                                }
                                ?>
                            </select>

                            <label for="language3_know">Language Know</label>
                            <select name="language3_know" id="language3_know">
                                <?php
                                echo ($language3_know == "Can read and write" || empty($language3_know))
                                    ? "<option value='Can read and write'>Can read and write</option>                                
                                        <option value='Can speak, read and write'>Can speak, read and write</option>"
                                    : "<option value='Can speak, read and write'>Can speak, read and write</option>                                
                                        <option value='Can read and write'>Can read and write</option>";
                                ?>
                            </select>
                        </div>

                    </div>

                    <!-- Modal footer -->
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" name="editLanguage" data-bs-dismiss="modal">Change Languages</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>

            </div>
        </div>
    </div>


    <!-- The Modal for profile image -->
    <div class="modal" id="profileModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="./server/server.php" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="user_id" value="<?php echo $user_id ?>">
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title">Change Profile image</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <!-- Modal body -->
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="imageUpload">Upload an Image:</label>
                            <input type="file" id="imageUpload" name="img" accept=".jpg, .jpeg, .png, .gif .svg">
                        </div>
                    </div>

                    <!-- Modal footer -->
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary" name="profile-image-update" >Submit</button>
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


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

    <!-- Bootstrap icons + JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>