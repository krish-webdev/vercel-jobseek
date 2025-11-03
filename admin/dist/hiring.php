<!doctype html>
<html lang="en">
<!--begin::Head-->

<head>

  <title>JobSeek ADMIN | Hiring</title>

  <?php
  session_start();
  if (isset($_SESSION['admin'])) {
  } else {
    header("location: ../");
    exit();
  }
  ?>
  <link rel="stylesheet" href="./css/toast.css">
  <link rel="preload" href="./css/adminlte.css" as="style" />
  <!--end::Accessibility Features-->
  <!--begin::Fonts-->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
    integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
    crossorigin="anonymous"
    media="print"
    onload="this.media='all'" />
  <!--end::Fonts-->
  <!--begin::Third Party Plugin(OverlayScrollbars)-->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
    crossorigin="anonymous" />
  <!--end::Third Party Plugin(OverlayScrollbars)-->
  <!--begin::Third Party Plugin(Bootstrap Icons)-->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    crossorigin="anonymous" />
  <!--end::Third Party Plugin(Bootstrap Icons)-->
  <!--begin::Required Plugin(AdminLTE)-->
  <link rel="stylesheet" href="./css/adminlte.css" />
  <!--end::Required Plugin(AdminLTE)-->
  <!-- apexcharts -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
    integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
    crossorigin="anonymous" />

  <!-- this is for table  -->
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

  <!-- DataTables CSS and JS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

  <!-- Optional: DataTables Responsive -->
  <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
  <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

  <style>
    table.dataTable th,
    table.dataTable td {
      white-space: nowrap;
    }

    input[type="text"] {
      width: 100%;
      padding: 4px;
      border: 1px solid #ccc;
      border-radius: 3px;
    }
  </style>

</head>


<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

  <?php require("../server/db.php") ?>

  <?php
  // print_r($_SESSION['admin']);
  $admin_name = $_SESSION['admin']['admin_name'];
  $admin_email = $_SESSION['admin']['admin_email'];
  ?>

  <!--begin::App Wrapper-->
  <div class="app-wrapper">

    <!--begin::Header-->
    <?php
      include("./header.php");
    ?>
    <!--end::Header-->

    <!--begin::Sidebar-->
    <?php
      include("./sidebare.php");
    ?>
    <!--end::Sidebar-->


    <?php
    // find apply request number
    $apply_request_number = 0;
    $apply_request = "select * from apply";
    $result = $conn->query($apply_request);
    if ($result) {
      $apply_request_number = $result->num_rows;
    }

    // find hiring post number
    $hiring_post_number = 0;
    $hiring_post = "select * from hiring";
    $result = $conn->query($hiring_post);
    if ($result) {
      $hiring_post_number = $result->num_rows;
    }

    // find how many company account in jobseek
    $company_account_number = 0;
    $company_account = "select * from users where role='company_recruiter'";
    $result = $conn->query($company_account);
    if ($result) {
      $company_account_number = $result->num_rows;
    }

    // find how many jobseeker account in jobseek
    $jobseeker_account_number = 0;
    $jobseeker_account = "select * from users where role='job_seeker'";
    $result = $conn->query($jobseeker_account);
    if ($result) {
      $jobseeker_account_number = $result->num_rows;
    }

    // find approve apply request number
    $approve_apply_request_number = 0;
    $apply_request = "select * from apply where apply_status='approve'";
    $result = $conn->query($apply_request);
    if ($result) {
      $approve_apply_request_number = $result->num_rows;
    }

    // find rejected apply request number
    $reject_apply_request_number = 0;
    $apply_request = "select * from apply where apply_status='reject'";
    $result = $conn->query($apply_request);
    if ($result) {
      $reject_apply_request_number = $result->num_rows;
    }

    // find rejected apply request number
    $pending_apply_request_number = 0;
    $apply_request = "select * from apply where apply_status='pending'";
    $result = $conn->query($apply_request);
    if ($result) {
      $pending_apply_request_number = $result->num_rows;
    }

    // find Jobs in surat
    $hiring_post_surat = 0;
    $hiring_request = "select * from hiring where city='surat'";
    $result = $conn->query($hiring_request);
    if ($result) {
      $hiring_post_surat = $result->num_rows;
    }

    // find Jobs in Ahmedabad
    $hiring_post_Ahmedabad = 0;
    $hiring_request = "select * from hiring where city='Ahmedabad'";
    $result = $conn->query($hiring_request);
    if ($result) {
      $hiring_post_Ahmedabad = $result->num_rows;
    }

    // find Jobs in Bengaluru
    $hiring_post_Bengaluru = 0;
    $hiring_request = "select * from hiring where city='Bengaluru'";
    $result = $conn->query($hiring_request);
    if ($result) {
      $hiring_post_Bengaluru = $result->num_rows;
    }

    // find Jobs in Chennai
    $hiring_post_Chennai = 0;
    $hiring_request = "select * from hiring where city='Chennai'";
    $result = $conn->query($hiring_request);
    if ($result) {
      $hiring_post_Chennai = $result->num_rows;
    }

    // find Jobs in Delhi
    $hiring_post_Delhi = 0;
    $hiring_request = "select * from hiring where city='Delhi'";
    $result = $conn->query($hiring_request);
    if ($result) {
      $hiring_post_Delhi = $result->num_rows;
    }

    // find Jobs in Mumbai
    $hiring_post_Mumbai = 0;
    $hiring_request = "select * from hiring where city='Mumbai'";
    $result = $conn->query($hiring_request);
    if ($result) {
      $hiring_post_Mumbai = $result->num_rows;
    }

    ?>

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
            </span>
            <span><?= htmlspecialchars($toastMessage) ?></span>
        </div>
    <?php } ?>


    <!--begin::App Main-->
    <main class="app-main">
      <!--begin::App Content Header-->
      <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Row-->
          <div class="row">
            <div class="col-sm-6">
              <h3 class="mb-0">Dashboard</h3>
            </div>
            <div class="col-sm-6">
              <!-- <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol> -->
            </div>
          </div>
          <!--end::Row-->
        </div>
        <!--end::Container-->
      </div>
      <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
          <!-- Info boxes -->
          <div class="row">
            <div class="col-12 col-sm-6 col-md-3">
              <div class="info-box">
                <span class="info-box-icon text-bg-primary shadow-sm">
                  <i class="bi bi-send"></i>
                </span>
                <div class="info-box-content">
                  <span class="info-box-text">Total Apply Request</span>
                  <span class="info-box-number">
                    <?= $apply_request_number ?>
                    <small>+</small>
                  </span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <!-- fix for small devices only -->
            <!-- <div class="clearfix hidden-md-up"></div> -->
            <div class="col-12 col-sm-6 col-md-3">
              <div class="info-box">
                <span class="info-box-icon text-bg-success shadow-sm">
                  <i class="bi bi-briefcase"></i>
                </span>
                <div class="info-box-content">
                  <span class="info-box-text">Total Hiring Post</span>
                  <span class="info-box-number">
                    <?= $hiring_post_number ?>
                    <small>+</small>
                  </span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-12 col-sm-6 col-md-3">
              <div class="info-box">
                <span class="info-box-icon text-bg-danger shadow-sm">
                  <i class="bi bi-buildings-fill"></i>
                </span>
                <div class="info-box-content">
                  <span class="info-box-text">Companies</span>
                  <span class="info-box-number">
                    <?= $company_account_number ?>
                    <small>+</small>
                  </span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
            <div class="col-12 col-sm-6 col-md-3">
              <div class="info-box">
                <span class="info-box-icon text-bg-warning shadow-sm">
                  <i class="bi bi-people-fill"></i>
                </span>
                <div class="info-box-content">
                  <span class="info-box-text">Job Seeker</span>
                  <span class="info-box-number">
                    <?= $jobseeker_account_number ?>
                    <small>+</small>
                  </span>
                </div>
                <!-- /.info-box-content -->
              </div>
              <!-- /.info-box -->
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
          <div class="card mb-4">
            <div class="card-header">
              <h3 class="card-title">Bordered Table</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <div class="table-responsive">
                <form action="../server/server_hiring.php" method="post">
                <table id="jobTable" class="table table-bordered table-striped table-hover">
                  <thead>
                    <tr>
                      <th style="max-width:10px">*</th>
                      <th>Job Title</th>
                      <th>Company Name</th>
                      <th>Job Category</th>
                      <th>Job Role</th>
                      <th>Salary</th>
                      <th>Experience</th>
                      <th>Job Type</th>
                      <th>City</th>
                      <th>Date</th>
                      <th>Edit</th>
                      <th>Delete</th>
                    </tr>
                  </thead>
                  <tbody>
                    
                    <?php

                    $query = "select * from hiring";
                    $result = $conn->query($query);

                    if ($result) {
                      foreach ($result as $row) {
                        $hiring_id     = $row['hiring_id'];
                        $email         = $row['email'];
                        $company_name  = $row['company_name'];
                        $job_category  = $row['job_category'];
                        $job_title     = $row['job_title'];
                        $job_role      = $row['job_role'];
                        $salary        = $row['salary'];
                        $experience    = $row['experience'];
                        $job_type      = $row['job_type'];
                        $city          = $row['city'];
                        $date          = $row['date'];

                        echo <<<HTML
                                <tr class="align-middle">
                                  <td class='hiring_id'>$hiring_id</td>
                                  <td class='job_title'>$job_title</td>
                                  <td class='company_name'>$company_name</td>
                                  <td class='job_category'>$job_category</td>
                                  <td class='job_role'>$job_role</td>
                                  <td class='salary'>$salary</td>
                                  <td class='experience'>$experience</td>
                                  <td class='job_type'>$job_type</td>
                                  <td class='city'>$city</td>
                                  <td class='date'>$date</td>
                                  <!-- <td>
                                    <button class='action-btn edit-btn'>Edit</button>
                                    <button class='action-btn update-btn' style='display:none;'>Update</button>
                                    <button class='action-btn cancel-btn' style='display:none;'>Cancel</button>
                                    <a href="delete.php?hiring_id={$row['hiring_id']}" class='action-btn delete-btn' onclick=\return confirm(Are you sure?)\>Delete</a>
                                  </td> -->
                                  <td>
                                    <button type="button" name="edit-btn" class="edit-btn btn btn-primary btn-sm">Edit</button>
                                    <button type="submit" name="save-hiring" class="save-btn btn btn-success btn-sm" style="display:none;">Save</button>
                                  </td>
                                  <td>
                                    <button type="submit" name="delete-btn" value="$hiring_id" class="delete-btn btn btn-danger btn-sm">Delete</button>
                                  </td>

                                  
                                </tr>
                              HTML;
                      }
                    }

                    ?>
                    
                  </tbody>
                </table>
                </form>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
        </div>
        <!--end::Container-->
      </div>
      <!--end::App Content-->

    </main>
    <!--end::App Main-->


    <!--begin::Footer-->
    <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Anything you want</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          Copyright &copy; 2025&nbsp;
          <a href="../../" class="text-decoration-none">JobSeek</a>.
        </strong>
        All rights reserved.
        <!--end::Copyright-->
      </footer>
    <!--end::Footer-->
  </div>
  <!--end::App Wrapper-->

  <!-- this is for table  -->
  <script>
  $(document).ready(function () {
    $('#jobTable').DataTable();

    // Edit button handler
    $('#jobTable').on('click', '.edit-btn', function () {
      let $row = $(this).closest('tr');

      $row.find('td').each(function(index) {
        if (index >= 10) return;

        let $cell = $(this);
        let value = $cell.text().trim();
        let classList = $cell.attr('class');
        let className = classList ? classList.split(' ')[0] : '';

        if (!className) return;

        if (className === 'hiring_id') {
          $cell.html(`
            ${value}
            <input type="hidden" name="${className}" value="${value}">
          `);
        } else {
          $cell.html(`<input type="text" name="${className}" class="form-control" value="${value}">`);
        }
      });

      $row.find('.edit-btn').hide();
      $row.find('.save-btn').show();
    });

    // Save button handler
    $('#jobTable').on('click', '.save-btn', function () {
      let $row = $(this).closest('tr');

      // Before submitting the form, remove all existing hidden inputs
      $('#jobForm').find('input[type="hidden"]').remove();

      // Append inputs from row to the form
      $row.find('input').each(function () {
        const name = $(this).attr('name');
        const value = $(this).val();
        $('<input>').attr({
          type: 'hidden',
          name: name,
          value: value
        }).appendTo('#jobForm');
      });

      // Add submit flag
      $('<input>').attr({
        type: 'hidden',
        name: 'save-hiring',
        value: '1'
      }).appendTo('#jobForm');

      $('#jobForm').submit();
    });
  });
</script>



  <!--begin::Script-->
  <!--begin::Third Party Plugin(OverlayScrollbars)-->
  <script
    src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
    crossorigin="anonymous"></script>
  <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
  <script
    src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    crossorigin="anonymous"></script>
  <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
    crossorigin="anonymous"></script>
  <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
  <script src="./js/adminlte.js"></script>
  <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
  <script>
    const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
    const Default = {
      scrollbarTheme: 'os-theme-light',
      scrollbarAutoHide: 'leave',
      scrollbarClickScroll: true,
    };
    document.addEventListener('DOMContentLoaded', function() {
      const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
      if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
        OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
          scrollbars: {
            theme: Default.scrollbarTheme,
            autoHide: Default.scrollbarAutoHide,
            clickScroll: Default.scrollbarClickScroll,
          },
        });
      }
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

</body>
<!--end::Body-->

</html>