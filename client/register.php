<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Naukri Registration</title>
    <link rel="stylesheet" href="./public/register.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <?php
        include("./server/db.php");
    ?>
    <header class="navbar">
        <div class="navbar-left">
            <a href="./">
                <img src="./img/logo.svg" alt="Naukri Logo" class="logo" />
            </a>
        </div>
        <div class="navbar-right">
            <p class="login-text">
                Already Registered? <a href="?login=true">Login</a> here
            </p>

        </div>
    </header>


    <div class="container">
        <div class="row">

            <div class="col-4">
                <div class="left-panel">
                    <div class="info-card">
                        <img src="./img/signup/illustration.png" alt="Illustration" class="illustration" />
                        <h3>On registering, you can</h3>
                        <ul>
                            <li><span class="check">✅</span> Build your profile and let recruiters find you</li>
                            <li><span class="check">✅</span> Get job postings delivered to your email</li>
                            <li><span class="check">✅</span> Find a job and grow your career</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-8">

                <main class="right-panel">
                    <h2>Create your Naukri profile</h2>
                    <p class="sub-heading">Search & apply to jobs from India’s No.1 Job Site</p>

                    <!-- <form action="./server/register_server.php" method="POST" id="signupForm"> -->
                    <form action="./server/server.php" method="POST" id="signupForm" enctype="multipart/form-data">

                        <div class="form-group">
                            <label for="role">Select Role <span class="required">*</span></label>
                            <select id="role" name="role">
                                <option value="job_seeker">Job Seeker</option>
                                <option value="company_recruiter">Company Recruiter</option>
                            </select>
                        </div>

                        <!-- when role == job_seeker -->
                        <div id="job_seeker">
                            <div class="form-group">
                                <label for="username">User Name <span class="required">*</span></label>
                                <input type="text" id="username" name="user_name" placeholder="What is your name?" value='krish' />
                            </div>

                            <div class="form-group">
                                <label>Select Gender <span class="required">*</span></label>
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
                            </div>

                            <div class="form-group">
                                <label for="city">Select your city <span class="required">*</span></label>
                                <select id="city" name="city">
                                    <?php
                                        $query = "select * from city order by city ASC";
                                        $result = $conn->query($query);
                                        if($result) {
                                            foreach($result as $row) {
                                                $city = $row['city'];
                                                echo "<option value='$city'>$city</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>


                        </div>

                        <!-- when role == company_recruiters -->
                        <div id="company_recruiter">
                            <div class="form-group" id="companyNameGroup">
                                <label for="comapany">Company Name <span class="required">*</span></label>
                                <input type="text" id="company" name="company_name" placeholder="What is your company name?" />
                            </div>

                            <div class="form-group">
                                <label for="company_category">Select category <span class="required">*</span></label>
                                <select id="company_category" name="company_category">
                                    <?php
                                        $query = "select * from category";
                                        $result = $conn->query($query);
                                        foreach($result as $row) {
                                            $category = $row['category'];
                                            echo "<option value='$category'>$category</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>



                        <div class="form-group">
                            <label for="email">Email ID <span class="required">*</span></label>
                            <input type="email" name="email" id="email" placeholder="Tell us your Email ID" value="aaa@test.com" />
                            <p class="help-text">We'll send relevant jobs and updates to this email</p>
                        </div>

                        <div class="form-group">
                            <label for="mobile">Mobile Number <span class="required">*</span></label>
                            <div class="mobile-input" id="mobile-box">
                                <span class="country-code">+91</span>
                                <input type="tel" class="mobile-inner-input" name="mobile" id="mobile"
                                    placeholder="Enter your mobile number" value='9999999999' />
                            </div>
                            <p class="help-text">Recruiters will contact you on this number</p>
                        </div>

                        <div class="form-group">
                            <label for="password">Password <span class="required">*</span></label>
                            <input type="password" name="password" id="password" placeholder="(Minimum 6 characters)" value='1234' />
                            <p class="help-text">This helps your account stay protected</p>
                        </div>
                        
                        <div class="form-group">
                            <label for="imageUpload">Upload an Image:</label>
                            <input type="file" id="imageUpload" name="img" accept=".jpg, .jpeg, .png, .gif .svg">
                        </div>

                        <div class="form-group terms-group">
                            <label class="checkbox">
                                <input type="checkbox" id="terms" checked />
                                <span>I agree to the <a href="#">Terms and Conditions</a> & <a href="#">Privacy Policy</a> of Naukri.com</span>
                            </label>
                        </div>

                        <!-- <button type="submit" name="submitBtn" class="register-btn" id="submitBtn">Register Now</button> -->
                        <input type="submit" name="submitBtn" value="Register Now" class="register-btn" id="submitBtn">

                    </form>

                    <p class="login">Already Registered? <a href="?login=true">Login here</a></p>
                </main>

            </div>
        </div>
    </div>


    <!-- spacer -->
    <div style="margin-bottom: 40px;"></div>



    <script>
        $(document).ready(function() {

            // Default selection and visibility
            $('#role').val('job_seeker');
            $('#job_seeker').show();
            $('#company_recruiter').hide();

            // Toggle role-specific sections
            $('#role').on('change', function() {
                const selectedRole = $(this).val();
                if (selectedRole === 'company_recruiter') {
                    $('#job_seeker').hide();
                    $('#company_recruiter').show();
                } else if (selectedRole === 'job_seeker') {
                    $('#company_recruiter').hide();
                    $('#job_seeker').show();
                }
            });


            $('#signupForm').on('submit', function(e) {
                let isValid = true;
                $('.error-message').remove();

                const role = $('#role').val();
                const username = $('#username').val().trim();
                const company = $('#company').val().trim();
                const mobile = $('#mobile').val().trim();
                const email = $('#email').val().trim();
                const password = $('#password').val().trim();
                const gender = $('input[name="gender"]:checked').val();
                const terms = $('#terms').is(':checked');


                if (mobile === '') {
                    isValid = false;
                    $('#mobile-box').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Mobile number is required.</div>');
                }
                if (email === '') {
                    isValid = false;
                    $('#email').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Email ID is required.</div>');
                }
                if (password === '') {
                    isValid = false;
                    $('#password').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Password is required.</div>');
                }
                if (!terms) {
                    isValid = false;
                    $('#terms').parent().after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">You must agree to terms & condition.</div>');
                }

                // Role-based validation
                if (role === 'job_seeker') {
                    if (username === '') {
                        isValid = false;
                        $('#username').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Full name is required.</div>');
                    }
                    if (!gender) {
                        isValid = false;
                        $('#gender-box').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Please select your gender.</div>');
                    }
                } else if (role === 'company_recruiter') {
                    if (company === '') {
                        isValid = false;
                        $('#company').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Company name is required.</div>');
                    }
                    if ($('#company_category').val() === '') {
                        isValid = false;
                        $('#company_category').after('<div class="error-message" style="color:red;font-size:13px;margin-top:4px;">Select a category.</div>');
                    }
                }


                if (!isValid) {
                    e.preventDefault();
                }

            });

            // this remove error message
            $('#username, #company, #email, #password').on('input', function() {
                if ($(this).val().trim() !== '') {
                    $(this).next('.error-message').remove();
                }
            });
            $('#mobile').on('input', function() {
                $('#mobile-box').next('.error-message').remove();
            });
            $('input[name="gender"]').on('change', function() {
                $('#gender-box').next('.error-message').remove();
            });
            $('#terms').on('change', function() {
                $(this).parent().next('.error-message').remove();
            });


        });
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</body>

</html>