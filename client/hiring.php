<html lang="en">
<head>
    <link rel="stylesheet" href="./public/register.css">
</head>

<body>

    <?php include("./client/header.php") ?>
    <?php include("./server/db.php") ?>
    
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


    



    <div class="container">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th scope="col">Hiring ID</th>
                        <th scope="col">Company Name</th>
                        <th scope="col">Job Title</th>
                        <th scope="col">Job Role</th>
                        <th scope="col">Job Category</th>
                        <th scope="col">Salary</th>
                        <th scope="col">Experience</th>
                        <th scope="col">Job Type</th>
                        <th scope="col">City</th>
                        <th scope="col">Created Date</th>
                        <th scope="col">Applicants</th>
                        <th scope="col">Edit Post</th>
                        <th scope="col">Delete Post</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $company_id = $_SESSION['user']['user_id'];
                    $company_name = $_SESSION['user']['user_name'];

                    $query = "select * from hiring where user_id=$company_id AND company_name='$company_name'";
                    $result = $conn->query($query);

                    if ($result->num_rows > 0) {
                        foreach ($result as $row) {
                            $hiring_id     = $row['hiring_id'];
                            $user_id       = $row['user_id'];
                            $email         = $row['email'];
                            $company_name  = ucwords($row['company_name']);
                            $job_category  = ucwords($row['job_category']);
                            $job_title     = ucwords($row['job_title']);
                            $job_role      = ucwords($row['job_role']);
                            $salary        = $row['salary'];
                            $experience    = $row['experience'];
                            $job_type      = ucwords($row['job_type']);
                            $city          = ucwords($row['city']);
                            $description   = $row['description'];
                            $skill1        = ucwords($row['skill1']);
                            $skill2        = ucwords($row['skill2']);
                            $skill3        = ucwords($row['skill3']);
                            $skill4        = ucwords($row['skill4']);
                            $skill5        = ucwords($row['skill5']);
                            $date          = $row['date'];

                            echo <<<HTML
                                    
                                        <tr class="align-middle">
                                            <th scope="row">$hiring_id</th>
                                            <td>$company_name</td>
                                            <td>$job_title</td>
                                            <td>$job_role</td>
                                            <td>$job_category</td>
                                            <td>$salary</td>
                                            <td>$experience</td>
                                            <td>$job_type</td>
                                            <td>$city</td>
                                            <td>$date</td>
                                            <form action="./server/server.php" method="post">
                                                <input type="hidden" name="hiring_id" value="$hiring_id">
                                                <td><button type="submit" class="blue-outline-btn" name="hiring-appicants" style="padding: 6px 14px; margin-top: 0;">Applicants</button></td>
                                                <td><button type="submit" class="blue-outline-btn" name="edit-hiring" style="padding: 6px 14px; margin-top: 0;">Edit</button></td>
                                                <td><a class="orange-btn delete-btn" style="padding: 6px 14px" data-bs-toggle="modal" data-bs-target="#myModal" data-id="$hiring_id">Delete</a></td>
                                            </form>
                                        </tr>

                                    HTML;
                        }
                    } else {
                        echo "<tr> 
                                    <td colspan='13' class='text-center py-4'> There are not any hiring post. </td>
                                </tr>";
                    }
                    ?>

                </tbody>
            </table>
        </div>

        <div style="margin-top: 30px">
            <a href="./?hiring-form=true" class="blue-btn mt-4">Create Hiring Post</a>
        </div>

    </div>


    <!-- delete button Modal -->
    <div id="myModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Hiring Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure to delete this post ?</p>
                    <form action="./server/server.php" method="post">
                        <input type="hidden" name="hiring_id" id="modalHiringId">
                        <button type="submit" class="register-btn" name="delete-hiring" style="padding: 6px 22px">Yes</button>
                        <button type="button" class="profile-btn" style="padding: 6px 14px" data-bs-dismiss="modal">Cancel</button>
                    </form>

                </div>

            </div>
        </div>
    </div>

    <?php include("./client/footer.php") ?>

    <!-- this is fetch hiring id from hiring form table to model  -->
    <script>
        const deleteButtons = document.querySelectorAll('.delete-btn');
        const modalHiringIdInput = document.getElementById('modalHiringId');

        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                modalHiringIdInput.value = id;
            });
        });
    </script>

    <!-- this is for toast message  -->
    <script>
        function showToast() {
            const toast = document.getElementById("toast");
            toast.classList.add("show");
            setTimeout(() => {
                toast.classList.remove("show");
            }, 3000);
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