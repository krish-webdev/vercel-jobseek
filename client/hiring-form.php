<!DOCTYPE html>
<html lang="en">

<head>

    <link rel="stylesheet" href="./public/register.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        .btn-close:hover {
            color: #000;
            background-color: transparent;
            opacity: 0.75;
        }
    </style>

</head>

<body>

    <?php

    if (!isset($_SESSION['user'])) {
        $number = [1, 2, 3, 4];
        $number_class = $number[array_rand($number)];
        if ($number_class == 1) {
            echo <<<HTML
        <div class="tenor-gif-embed" data-postid="14700180" data-share-method="host" data-aspect-ratio="0.559375" data-width="50%"><a href="https://tenor.com/view/pehli-fursat-me-nikal-nikal-lawde-gif-14700180">Pehli Fursat Me Nikal Nikal Lawde GIF</a>from <a href="https://tenor.com/search/pehli+fursat+me+nikal-gifs">Pehli Fursat Me Nikal GIFs</a></div> <script type="text/javascript" async src="https://tenor.com/embed.js"></script>
        HTML;
        } elseif ($number_class == 2) {
            echo <<<HTML
        <div class="tenor-gif-embed" data-postid="15171771" data-share-method="host" data-aspect-ratio="1" data-width="50%"><a href="https://tenor.com/view/piche-to-dekho-ahmed-shah-sabbir31x-piche-dekho-piche-udhar-dekho-gif-15171771">Piche To Dekho Ahmed Shah GIF</a>from <a href="https://tenor.com/search/piche+to+dekho-gifs">Piche To Dekho GIFs</a></div> <script type="text/javascript" async src="https://tenor.com/embed.js"></script>
        HTML;
        } elseif ($number_class == 3) {
            echo <<<HTML
        <div class="tenor-gif-embed" data-postid="25996869" data-share-method="host" data-aspect-ratio="1.79775" data-width="50%"><a href="https://tenor.com/view/bahut-tej-ho-rahe-ho-carryminati-fun-funny-gif-25996869">Bahut Tej Ho Rahe Ho Carryminati GIF</a>from <a href="https://tenor.com/search/bahut+tej+ho+rahe+ho-gifs">Bahut Tej Ho Rahe Ho GIFs</a></div> <script type="text/javascript" async src="https://tenor.com/embed.js"></script>
        HTML;
        } elseif ($number_class == 4) {
            echo <<<HTML
        <div class="tenor-gif-embed" data-postid="17744295504868614136" data-share-method="host" data-aspect-ratio="1" data-width="50%"><a href="https://tenor.com/view/rom-rom-rom-rom-bhaiyo-bhaiyo-system-paad-denge-system-gif-17744295504868614136">Rom Rom Rom Rom Bhaiyo GIF</a>from <a href="https://tenor.com/search/rom+rom-gifs">Rom Rom GIFs</a></div> <script type="text/javascript" async src="https://tenor.com/embed.js"></script>
        HTML;
        }
    } else {
    ?>

        <!-- spacer -->
        <div style="margin-bottom: 40px;"></div>

        <div class="container">

            <?php
            include("./server/db.php");
            if (isset($_SESSION['user'])) {
                $email = $_SESSION['user']['email'];
                $user_id = $_SESSION['user']['user_id'];
                $company_name = $_SESSION['user']['user_name'];
            }
            ?>

            <div class="row">

                <div class="col-4">
                    <div class="left-panel">
                        <div class="info-card">
                            <img src="./img/signup/illustration.png" alt="Illustration" class="illustration" />
                            <h3>Make Post for Job</h3>
                            <ul>
                                <li><span class="check">✅</span> Lorem ipsum dolor sit amet consectetur adipisicing elit.</li>
                                <li><span class="check">✅</span> Lorem ipsum dolor sit amet consectetur.</li>
                                <li><span class="check">✅</span> Lorem ipsum dolor sit amet consectetur adipisicing.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-8">

                    <main class="right-panel">
                        <h2>Create Hiring Post For Your Company</h2>
                        <p class="sub-heading">Search & apply to jobs from India’s No.1 Job Site</p>

                        <form action="./server/server.php" method="POST" id="hiringForm">
                            <input type="hidden" name="user_id" value="<?php echo $user_id ?>">
                            <input type="hidden" name="email" value="<?php echo $email ?>">
                            <input type="hidden" name="company_name" value="<?php echo $company_name ?>">
                            <input type="hidden" name="company_logo" value="<?php echo $_SESSION['user']['profile_img'] ?>">
                            <div class="form-group" id="companyNameGroup">
                                <label for="comapany">Company Name <span class="required">*</span></label>
                                <input type="text" id="company" placeholder="What is your company name?" value="<?php echo $company_name ?>" disabled />
                            </div>

                            <div class="form-group">
                                <label for="job_category">Select job category <span class="required">*</span></label>
                                <select id="job_category" name="job_category">
                                    <?php
                                    $query = "select * from category";
                                    $result = $conn->query($query);
                                    foreach ($result as $row) {
                                        $category = $row['category'];
                                        echo "<option value='$category'>$category</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="job_title">Job Title <span class="required">*</span></label>
                                <input type="text" id="job_title" name="job_title" placeholder="What is your job name?" />
                            </div>

                            <div class="form-group">
                                <label for="job_role">Job Role <span class="required">*</span></label>
                                <input type="text" id="job_role" name="job_role" placeholder="What is your job role?" />
                            </div>

                            <div class="form-group">
                                <label for="salary">Select Salary <span class="required">*</span></label>
                                <select id="salary" name="salary">
                                    <option value="Not Disclosed">Not Disclosed</option>
                                    <option value="Below 1000">Below 10000</option>
                                    <option value="10000-20000">10000-20000</option>
                                    <option value="20000-30000">20000-30000</option>
                                    <option value="30000-40000">30000-40000</option>
                                    <option value="50000+">50000+</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="Experience">Select Experience <span class="required">*</span></label>
                                <select id="Experience" name="experience">
                                    <option value="fresher">Fresher</option>
                                    <option value="1Yrs">1 Yrs</option>
                                    <option value="2Yrs">2 Yrs</option>
                                    <option value="3Yrs">3 Yrs</option>
                                    <option value="4Yrs">4 Yrs</option>
                                    <option value="5Yrs">5 Yrs</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="job_type">Select Job Type <span class="required">*</span></label>
                                <select id="job_type" name="job_type">
                                    <option value="Internship">Internship</option>
                                    <option value="Full-Time">Full Time</option>
                                    <option value="Part-Time">Part Time</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="city">Select your city <span class="required">*</span></label>
                                <select id="city" name="city">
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
                                <label for="skill1">Add Job Skills</label>
                                <input type="text" id="skill1" name="skill1" placeholder="Add Your Skill 1" />
                                <input type="text" id="skill2" name="skill2" placeholder="Add Your Skill 2" />
                                <input type="text" id="skill3" name="skill3" placeholder="Add Your Skill 3" />
                                <input type="text" id="skill4" name="skill4" placeholder="Add Your Skill 4" />
                                <input type="text" id="skill5" name="skill5" placeholder="Add Your Skill 5" />
                            </div>

                            <div class="form-group">
                                <label for="description">Job description<span class="required">*</span></label>
                                <textarea id="description" name="description" class="form-control styled-textarea" rows="4" placeholder="Enter job details here..."></textarea>
                            </div>

                            <div class="form-group">
                                <label for="password">Enter Password For Security <span class="required">*</span></label>
                                <input type="password" name="password" id="password" placeholder="enter password here" />
                                <p class="help-text">This helps your account stay protected</p>
                            </div>



                            <div class="form-group terms-group">
                                <label class="checkbox">
                                    <input type="checkbox" id="terms" />
                                    <span>I agree to the <a href="#">Terms and Conditions</a> & <a href="#">Privacy Policy</a> of Naukri.com</span>
                                </label>
                            </div>

                            <!-- <button type="submit" name="submitBtn" class="register-btn" id="submitBtn">Register Now</button> -->
                            <input type="submit" name="hiringBtn" value="Hiring Now" class="register-btn" id="submitBtn">

                        </form>

                    </main>

                </div>
            </div>
        </div>


        <!-- spacer -->
        <div style="margin-bottom: 40px;"></div>



        <script>
            $(document).ready(function() {
                $('#hiringForm').on('submit', function(e) {
                    let isValid = true;
                    $('.error-message').remove();

                    const company = $('#company_name').val().trim();
                    const job_category = $('#job_category').val().trim();
                    const job_title = $('#job_title').val().trim();
                    const job_role = $('#job_role').val().trim();
                    const salary = $('#salary').val().trim();
                    const experience = $('#Experience').val().trim();
                    const job_type = $('#job_type').val().trim();
                    const city = $('#city').val().trim();
                    const description = $('#description').val().trim();
                    const password = $('#password').val().trim();
                    const terms = $('#terms').is(':checked');

                    if (company === '') {
                        isValid = false;
                        $('#company').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Company name is required.</div>');
                    }

                    if (job_category === '') {
                        isValid = false;
                        $('#job_category').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Job category is required.</div>');
                    }

                    if (job_title === '') {
                        isValid = false;
                        $('#job_title').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Job title is required.</div>');
                    }

                    if (job_role === '') {
                        isValid = false;
                        $('#job_role').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Job role is required.</div>');
                    }

                    if (salary === '') {
                        isValid = false;
                        $('#salary').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Salary selection is required.</div>');
                    }

                    if (experience === '') {
                        isValid = false;
                        $('#Experience').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Experience selection is required.</div>');
                    }

                    if (job_type === '') {
                        isValid = false;
                        $('#job_type').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Job type selection is required.</div>');
                    }

                    if (city === '') {
                        isValid = false;
                        $('#city').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">City is required.</div>');
                    }

                    if (description === '') {
                        isValid = false;
                        $('#description').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Job description is required.</div>');
                    }

                    if (password === '') {
                        isValid = false;
                        $('#password').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Password is required for creating hiring post.</div>');
                    }

                    if (!terms) {
                        isValid = false;
                        $('#terms').parent().after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">You must agree to the Terms and Conditions.</div>');
                    }

                    if (!isValid) {
                        e.preventDefault();
                    }
                });

                // Remove error message on input/change
                $('#company, #job_category, #job_title, #job_role, #salary, #Experience, #job_type, #city, #description, #password').on('input change', function() {
                    if ($(this).val().trim() !== '') {
                        $(this).next('.error-message').remove();
                    }
                });

                $('#terms').on('change', function() {
                    $(this).parent().next('.error-message').remove();
                });
            });
        </script>


        <!-- Auto-close alert after 3 seconds -->
        <script>
            setTimeout(() => {
                const alertEl = document.querySelector('.alert');
                if (alertEl) {
                    // Create Bootstrap alert instance if not already
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
                    bsAlert.close();
                }
            }, 3000);
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <?php } ?>

</body>

</html>