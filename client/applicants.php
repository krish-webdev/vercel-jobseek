<html lang="en">

<head>
    <style>
        @import url('https://fonts.cdnfonts.com/css/satoshi');

        body {
            font-family: 'Satoshi', sans-serif;
            background-color: #f8f9fa;
        }

        .company_name_applicants {
            font-size: 26px;
            font-weight: 600;
            text-align: center;
        }

        .job_title_applicants {
            font-size: 20px;
            font-weight: 400;
            text-align: center;
        }
    </style>
</head>

<body>


    <?php
    if (!isset($_SESSION['user'])) {
        header("location: ./");
        exit();
    } elseif (isset($_SESSION['user']) && $_SESSION['user']['role'] == "job_seeker") {
        header("location: ./");
        exit();
    }
    ?>

    <?php include("./server/db.php") ?>
    <?php include("./client/header.php") ?>


    <div class="container mt-4">
        <?php
        if (!isset($_SESSION['hiring_id_applicants'])) {
            header("location: ./?hiring=true");
        } else {
            $hiring_id = $_SESSION['hiring_id_applicants'];
            unset($_SESSION['hiring_id_applicatns']);

            $query = "select * from hiring where hiring_id=$hiring_id";
            $result = $conn->query($query);

            if ($result) {
                foreach ($result as $row) {
                    $company_name = $row['company_name'];
                    $job_title = $row['job_title'];
                    echo "<h1 class='company_name_applicants'> $company_name </h1>";
                    echo "<p class='job_title_applicants'> $job_title </p>";
                }
            }


            echo <<<HTML
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">Comapany Name</th>
                            <th scope="col">Job Title</th>
                            <th scope="col">Apply ID</th>
                            <th scope="col">Applicant Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Mobile</th>
                            <th scope="col">Gender</th>
                            <th scope="col">City</th>
                            <th scope="col">Resume</th>
                            <th scope="col">Apply Date</th>
                            <th scope="col">Approve</th>
                            <th scope="col">Reject</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
        HTML;

            $query = "select a.*, u.resume_file from apply a JOIN users u ON a.user_id_apply = u.user_id where a.hiring_id=$hiring_id";
            $result = $conn->query($query);

            if ($result) {
                foreach ($result as $row) {
                    $apply_id = $row['apply_id'];
                    $user_id_apply = $row['user_id_apply'];
                    $applicant_name = ucwords($row['user_name']);
                    $email = $row['email'];
                    $mobile = $row['mobile'];
                    $gender = ucfirst($row['gender']);
                    $city = ucwords($row['city']);
                    $job_title = ucwords($row['job_title']);
                    $company_name = ucwords($row['company_name']);
                    $apply_date = $row['apply_date'];
                    $apply_status = ucfirst($row['apply_status']);

                    if ($apply_status == "Approve") {
                        $apply_class = "bg-success";
                    } elseif ($apply_status == "Reject") {
                        $apply_class = "bg-danger px-4";
                    } else {
                        $apply_class = "bg-secondary";
                    }

                    $resume_file = ($row['resume_file']=='0') ? './?applicants=true' : $row['resume_file'];
                    $resume_status = ($row['resume_file']=='0') ? '-' : 'Check Resume';
                    $resume_target = ($row['resume_file']=='0') ? '' : 'target="_blank"';

                    echo <<<HTML
                    <tr class="align-middle">
                        <th scope="row">$company_name</th>
                        <th>$job_title</th>
                        <th>$apply_id</th>
                        <td>$applicant_name</td>
                        <td>$email</td>
                        <td>$mobile</td>
                        <td>$gender</td>
                        <td>$city</td>
                        <td><a href="$resume_file" $resume_target >$resume_status</a></td>
                        <td style="min-width: 120px">$apply_date</td>
                        <form action="./server/server.php" method="post">
                            <input type="hidden" name="hiring_id" value="$hiring_id">
                            <input type="hidden" name="user_id_apply" value="$user_id_apply">
                            <td><button type="submit" class="blue-outline-btn" name="approve_apply_btn" style="padding: 6px 14px; margin-top: 0;">Approve</button></td>
                            <td><button type="submit" class="orange-outline-btn" name="reject_apply_btn" style="padding: 6px 14px; margin-top: 0;">Reject</button></td>
                        </form>
                        <td><h4><span class="badge $apply_class">$apply_status</span></h4></td>
                        
                    </tr>
                HTML;
                }
            }
            echo "</tbody>
                </table>
            </div>";
        }
        ?>

    </div>

    <?php include("./client/footer.php") ?>

</body>

</html>