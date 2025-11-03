<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="./public/register.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    <div class="container">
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





            <?php
            include("./server/db.php");

            // if hiring form is show for edit post 
            if (isset($_SESSION['edit_hiring_id'])) {
                $hiring_id = $_SESSION['edit_hiring_id'];

                $query = "select * from hiring where hiring_id=$hiring_id";
                $result = $conn->query($query);
                if ($result) {
                    foreach ($result as $row) {
                        foreach ($result as $row) {
                            $hiring_id     = $row['hiring_id'];
                            $user_id       = $row['user_id'];
                            $email         = $row['email'];
                            $company_name  = ucwords($row['company_name']);
                            $job_category  = ucwords($row['job_category']);
                            $job_title     = ucwords($row['job_title']);
                            $job_role      = ucwords($row['job_role']);
                            $salary        = ucwords($row['salary']);
                            $experience    = ucwords($row['experience']);
                            $job_type      = ucwords($row['job_type']);
                            $city          = ucwords($row['city']);
                            $description   = $row['description'];
                            $skill1        = ucwords($row['skill1']);
                            $skill2        = ucwords($row['skill2']);
                            $skill3        = ucwords($row['skill3']);
                            $skill4        = ucwords($row['skill4']);
                            $skill5        = ucwords($row['skill5']);


                            echo <<<HTML
                                    <div class="col-8">
                                    <main class="right-panel">
                                        <h2>Update Hiring Post</h2>
                                        <p class="sub-heading">Search & apply to jobs from India’s No.1 Job Site</p>

                                        <form action="./server/server.php" method="POST" id="hiringForm">
                                            <input type="hidden" name="user_id" value="$user_id">
                                            <input type="hidden" name="email" value="$email">
                                            <input type="hidden" name="company_name" value="$company_name">
                                            <div class="form-group" id="companyNameGroup">
                                                <label for="comapany">Company Name <span class="required">*</span></label>
                                                <input type="text" id="company_name" value="$company_name" disabled />
                                            </div>

                                            <div class="form-group">
                                                <label for="job_category">Select job category <span class="required">*</span></label>
                                                <select id="job_category" name="job_category">
                                                    <option value='$job_category'>$job_category</option>
                                    HTML;

                            $query = "select * from category";
                            $result = $conn->query($query);
                            foreach ($result as $row) {
                                $category_name = $row['category'];
                                echo "<option value='$category_name'>$category_name</option>";
                            }
                            echo <<<HTML
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="job_title">Job Title <span class="required">*</span></label>
                                                <input type="text" id="job_title" name="job_title" value="$job_title" />
                                            </div>

                                            <div class="form-group">
                                                <label for="job_role">Job Role <span class="required">*</span></label>
                                                <input type="text" id="job_role" name="job_role" value="$job_role" />
                                            </div>

                                            <div class="form-group">
                                                <label for="salary">Select Salary <span class="required">*</span></label>
                                                <select id="salary" name="salary">
                                                    <option value="$salary">$salary</option>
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
                                                    <option value="$experience">$experience</option>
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
                                                    <option value="$job_type">$job_type</option>
                                                    <option value="Internship">Internship</option>
                                                    <option value="Full-Time">Full Time</option>
                                                    <option value="Part-Time">Part Time</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="city">Select your city <span class="required">*</span></label>
                                                <select id="city" name="city">
                                                    <option value='$city'>$city</option>
                                    HTML;
                            $query = "select * from city order by city ASC";
                            $result = $conn->query($query);
                            if ($result) {
                                foreach ($result as $row) {
                                    $city_name = $row['city'];
                                    // echo ($city_name == $city) ? "<option value='$city_name' active>$city_name</option>" : "<option value='$city_name'>$city_name</option>";
                                    echo "<option value='$city_name'>$city_name</option>";
                                }
                            }
                            echo <<<HTML
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label for="skill1">Add Job Skills</label>
                                                <input type="text" id="skill1" name="skill1" value="$skill1" />
                                                <input type="text" id="skill2" name="skill2" value="$skill2" />
                                                <input type="text" id="skill3" name="skill3" value="$skill3" />
                                                <input type="text" id="skill4" name="skill4" value="$skill4" />
                                                <input type="text" id="skill5" name="skill5" value="$skill5" />
                                            </div>

                                            <div class="form-group">
                                                <label for="description">Job description<span class="required">*</span></label>
                                                <textarea id="description" name="description" class="form-control styled-textarea" rows="4" placeholder="Enter job details here...">$description</textarea>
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
                                            <input type="submit" name="hiring-update-Btn" value="Update Now" class="blue-btn" id="submitBtn">
                                        </form>
                                        <form action="./server/server.php" method="post" style="margin-top: 10px">
                                            <input type="submit" name="hiring-update-cancel-Btn" value="Cancel" class="orange-outline-btn" >
                                        </form>
                                    </main>
                                    </div>
                                HTML;
                        }
                    }
                }
            }
            ?>
        </div>
    </div>

    <!-- this script for form validation  -->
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


</body>

</html>