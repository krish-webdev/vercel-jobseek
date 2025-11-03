<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Profile Card</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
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
    .upload-box button {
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
    .company-icon {
        height: 100px;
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

    <?php
        (isset($_SESSION['user']))
            ? $user_id = $_SESSION['user']['user_id']
            : $user_id = 0;
        
        include("./server/db.php");
        $query = "select * from users where user_id=$user_id";
        $result = $conn->query($query);
        if($result) {
            foreach($result as $row) {
                $company_name = $row['user_name'];
                $company_category = $row['company_category'];
                $mobile = $row['mobile'];
                $email = $row['email'];
            }
        }
    ?>

    <?php include("./client/header.php") ?>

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
                    <a href="#" style="text-decoration: none;" title="Edit your profile">
                        <h4 class="mb-1"> <?php echo ucwords($company_name) ?> <img src="./img/profile/edit.svg" alt="Edit Icon"></h4>
                    </a>
                    <!-- <p class="mb-1 fw-medium text-secondary">BCA</p>
                    <p class="text-muted mb-2">Veer Narmad South Gujarat University (VNSGU)</p> -->
                    <div class="row">
                        <!-- <div class="col-sm-6">
                            
                        </div> -->
                        <div class="col-sm-12">
                            <p class="profile-line">
                                <img src="./img/profile/mail.svg" alt="Call Icon" class="icon company-icon">
                                Company Category : <?php echo ucwords($company_category) ?>
                                <img src="./img/profile/true.svg" alt="Verified Icon" class="verified-icon">
                            </p>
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
                            <span class="fw-bold text-dark">Hiring Post</span>
                            <span class="text-muted" style="font-size: 1.2rem;">›</span>
                        </div>
                    </a>

                    <div class="row text-center">
                        <div class="col border-end">
                            <h4 class="mb-0 fw-semibold">1</h4>
                            <small class="text-muted">Number of Post</small>
                        </div>
                        <div class="col">
                            <h4 class="mb-0 fw-semibold">0</h4>
                            <small class="text-muted">Number of Apply</small>
                        </div>
                    </div>
                </div>

            </div>


        </div>

        <div class="p-4" id="test">
            <a href='./server/server.php?logout=true' name="logout" class="register-btn" style="text-decoration: none;">Logout</a>
            <a href='./server/server.php?delete_account=true' name="delete_account" class="delete-btn" style="text-decoration: none;">Delete</a>
        </div>

        <div class="row mt-4">
            <div class="col-2 px-0">
                   

            </div>
            <div class="col-10 ps-4 pe-0">
                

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

    <!-- Bootstrap icons + JS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>