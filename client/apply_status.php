<html lang="en">

<head>
    <style>
        @import url('https://fonts.cdnfonts.com/css/satoshi');

        body {
            font-family: 'Satoshi', sans-serif;
            background-color: #f8f9fa;
        }
    </style>
</head>

<body>

    <?php
    if (!isset($_SESSION['user'])) {
        header("location: ./");
        exit();
    } elseif (isset($_SESSION['user']) && $_SESSION['user']['role'] == "company_recruiter") {
        header("location: ./");
        exit();
    }
    ?>

    <?php include("./server/db.php"); ?>

    <?php include("./client/header.php") ?>

    <div class="container mt-3">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Job Title</th>
                        <th>Company Name</th>
                        <th>Apply Status</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                        $user_id = $_SESSION['user']['user_id'];

                        $query = "select * from apply where user_id_apply=$user_id";
                        $result = $conn->query($query);
                        $count=0;
                        if ($result) {
                            foreach($result as $row) {
                                $job_title = $row['job_title'];
                                $company_name = $row['company_name'];
                                $apply_status = ucwords($row['apply_status']);
                                $hiring_id = $row['hiring_id'];
                                $count++;
                                
                                if ($apply_status == "Approve") {
                                    $apply_class = "bg-success";
                                } elseif ($apply_status == "Reject") {
                                    $apply_class = "bg-danger";
                                } else {
                                    $apply_class = "bg-secondary";
                                }

                                echo "<tr class='align-middle'>
                                            <td><a href='./?apply=true&job=$hiring_id' class='text-decoration-none text-dark'>$count</a></td>
                                            <td><a href='./?apply=true&job=$hiring_id' class='text-decoration-none text-dark'>$job_title</a></td>
                                            <td><a href='./?apply=true&job=$hiring_id' class='text-decoration-none text-dark'>$company_name</a></td>
                                            <td><span class='badge $apply_class'>$apply_status</span></td>
                                        </tr>";

                            }
                        }
                    ?>

                    
                </tbody>
            </table>
        </div>
    </div>

    <?php include("./client/footer.php") ?>

</body>

</html>