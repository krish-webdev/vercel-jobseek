<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>

    <?php
      session_start();
      if (isset($_SESSION['admin'])) {

      } else {
        header("location: ../");
        exit();
      }
    ?>
    <title>JobSeek ADMIN | Dashboard</title>

    <link rel="preload" href="./css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->
    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media='all'"
    />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="./css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
    <!-- apexcharts -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />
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
        if($result) {
          $apply_request_number = $result->num_rows;
        }

        // find hiring post number
        $hiring_post_number = 0;
        $hiring_post = "select * from hiring";
        $result = $conn->query($hiring_post);
        if($result) {
          $hiring_post_number = $result->num_rows;
        }

        // find how many company account in jobseek
        $company_account_number = 0;
        $company_account = "select * from users where role='company_recruiter'";
        $result = $conn->query($company_account);
        if($result) {
          $company_account_number = $result->num_rows;
        }

        // find how many jobseeker account in jobseek
        $jobseeker_account_number = 0;
        $jobseeker_account = "select * from users where role='job_seeker'";
        $result = $conn->query($jobseeker_account);
        if($result) {
          $jobseeker_account_number = $result->num_rows;
        }

        // find approve apply request number
        $approve_apply_request_number = 0;
        $apply_request = "select * from apply where apply_status='approve'";
        $result = $conn->query($apply_request);
        if($result) {
          $approve_apply_request_number = $result->num_rows;
        }

        // find rejected apply request number
        $reject_apply_request_number = 0;
        $apply_request = "select * from apply where apply_status='reject'";
        $result = $conn->query($apply_request);
        if($result) {
          $reject_apply_request_number = $result->num_rows;
        }

        // find rejected apply request number
        $pending_apply_request_number = 0;
        $apply_request = "select * from apply where apply_status='pending'";
        $result = $conn->query($apply_request);
        if($result) {
          $pending_apply_request_number = $result->num_rows;
        }
        
        // find Jobs in surat
        $hiring_post_surat = 0;
        $hiring_request = "select * from hiring where city='surat'";
        $result = $conn->query($hiring_request);
        if($result) {
          $hiring_post_surat = $result->num_rows;
        }

        // find Jobs in Ahmedabad
        $hiring_post_Ahmedabad = 0;
        $hiring_request = "select * from hiring where city='Ahmedabad'";
        $result = $conn->query($hiring_request);
        if($result) {
          $hiring_post_Ahmedabad = $result->num_rows;
        }

        // find Jobs in Bengaluru
        $hiring_post_Bengaluru = 0;
        $hiring_request = "select * from hiring where city='Bengaluru'";
        $result = $conn->query($hiring_request);
        if($result) {
          $hiring_post_Bengaluru = $result->num_rows;
        }

        // find Jobs in Chennai
        $hiring_post_Chennai = 0;
        $hiring_request = "select * from hiring where city='Chennai'";
        $result = $conn->query($hiring_request);
        if($result) {
          $hiring_post_Chennai = $result->num_rows;
        }

        // find Jobs in Delhi
        $hiring_post_Delhi = 0;
        $hiring_request = "select * from hiring where city='Delhi'";
        $result = $conn->query($hiring_request);
        if($result) {
          $hiring_post_Delhi = $result->num_rows;
        }

        // find Jobs in Mumbai
        $hiring_post_Mumbai = 0;
        $hiring_request = "select * from hiring where city='Mumbai'";
        $result = $conn->query($hiring_request);
        if($result) {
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
              <div class="col-sm-6"><h3 class="mb-0">Dashboard</h3></div>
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
            <!--begin::Row-->
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h5 class="card-title">Recap Report</h5>
                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <div class="btn-group">
                        <!-- <button
                          type="button"
                          class="btn btn-tool dropdown-toggle"
                          data-bs-toggle="dropdown"
                        >
                          <i class="bi bi-wrench"></i>
                        </button> -->
                        <!-- <div class="dropdown-menu dropdown-menu-end" role="menu">
                          <a href="#" class="dropdown-item">Action</a>
                          <a href="#" class="dropdown-item">Another action</a>
                          <a href="#" class="dropdown-item"> Something else here </a>
                          <a class="dropdown-divider"></a>
                          <a href="#" class="dropdown-item">Separated link</a>
                        </div> -->
                      </div>
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <!--begin::Row-->
                    <div class="row">
                      <div class="col-md-8">
                        <p class="text-center">
                          <strong>Report: 1 Jan, 2025 - 30 Jul, 2025</strong>
                        </p>
                        <div id="sales-chart"></div>
                      </div>
                      <!-- /.col -->
          <!-- number of achivement hiring, apply and account  -->
                      <div class="col-md-4">
                        <p class="text-center"><strong>Number of Achivement</strong></p>
                        <div class="progress-group">
                          JobSeeker Account
                          <span class="float-end"><b><?= $jobseeker_account_number ?></b>/100</span>
                          <div class="progress progress-sm">
                            <div class="progress-bar text-bg-primary" style="width: <?= $jobseeker_account_number ?>%"></div>
                          </div>
                        </div>
                        <!-- /.progress-group -->
                        <div class="progress-group">
                          Company Recuters Account
                          <span class="float-end"><b><?= $company_account_number ?></b>/100</span>
                          <div class="progress progress-sm">
                            <div class="progress-bar text-bg-danger" style="width: <?= $company_account_number ?>%"></div>
                          </div>
                        </div>
                        <!-- /.progress-group -->
                        <div class="progress-group">
                          <span class="progress-text">Hiring Post Number</span>
                          <span class="float-end"><b><?= $hiring_post_number ?></b>/100</span>
                          <div class="progress progress-sm">
                            <div class="progress-bar text-bg-success" style="width: <?= $hiring_post_number ?>%"></div>
                          </div>
                        </div>
                        <!-- /.progress-group -->
                        <div class="progress-group">
                          Apply Request for Jobs
                          <span class="float-end"><b><?= $apply_request_number ?></b>/100</span>
                          <div class="progress progress-sm">
                            <div class="progress-bar text-bg-warning" style="width: <?= $apply_request_number ?>%"></div>
                          </div>
                        </div>
                        <!-- /.progress-group -->
                      </div>
                      <!-- /.col -->
                    </div>
                    <!--end::Row-->
                  </div>
                  <!-- ./card-body -->
                  <div class="card-footer">
                    <!--begin::Row-->
                    <div class="row">
                      <div class="col-md-3 col-6">
                        <div class="text-center border-end">
                          <span class="text-success">
                            <i class="bi bi-caret-up-fill"></i> 17%
                          </span>
                          <h5 class="fw-bold mb-0">$35,210.43</h5>
                          <span class="text-uppercase">TOTAL REVENUE</span>
                        </div>
                      </div>
                      <!-- /.col -->
                      <div class="col-md-3 col-6">
                        <div class="text-center border-end">
                          <span class="text-info"> <i class="bi bi-caret-left-fill"></i> 0% </span>
                          <h5 class="fw-bold mb-0">$10,390.90</h5>
                          <span class="text-uppercase">TOTAL COST</span>
                        </div>
                      </div>
                      <!-- /.col -->
                      <div class="col-md-3 col-6">
                        <div class="text-center border-end">
                          <span class="text-success">
                            <i class="bi bi-caret-up-fill"></i> 20%
                          </span>
                          <h5 class="fw-bold mb-0">$24,813.53</h5>
                          <span class="text-uppercase">TOTAL PROFIT</span>
                        </div>
                      </div>
                      <!-- /.col -->
                      <div class="col-md-3 col-6">
                        <div class="text-center">
                          <span class="text-danger">
                            <i class="bi bi-caret-down-fill"></i> 18%
                          </span>
                          <h5 class="fw-bold mb-0">1200</h5>
                          <span class="text-uppercase">GOAL COMPLETIONS</span>
                        </div>
                      </div>
                    </div>
                    <!--end::Row-->
                  </div>
                  <!-- /.card-footer -->
                </div>
                <!-- /.card -->
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->

            <!--begin::Row-->
            <div class="row">
              <!-- Start col -->
              <div class="col-md-8">
                <!--begin::Row-->
                <div class="row g-4 mb-4">
                  <div class="col-md-6">

                    <!-- DIRECT CHAT -->
                    <div class="card direct-chat direct-chat-warning">
                      <div class="card-header">
                        <h3 class="card-title">Direct Chat</h3>
                        <div class="card-tools">
                          <span title="3 New Messages" class="badge text-bg-warning"> 3 </span>
                          <button
                            type="button"
                            class="btn btn-tool"
                            data-lte-toggle="card-collapse"
                          >
                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                          </button>
                          <button
                            type="button"
                            class="btn btn-tool"
                            title="Contacts"
                            data-lte-toggle="chat-pane"
                          >
                            <i class="bi bi-chat-text-fill"></i>
                          </button>
                          <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                            <i class="bi bi-x-lg"></i>
                          </button>
                        </div>
                      </div>
                      <!-- /.card-header -->
                      <div class="card-body">
                        <!-- Conversations are loaded here -->
                        <div class="direct-chat-messages">
                          <!-- Message. Default to the start -->
                          <div class="direct-chat-msg">
                            <div class="direct-chat-infos clearfix">
                              <span class="direct-chat-name float-start"> Alexander Pierce </span>
                              <span class="direct-chat-timestamp float-end"> 23 Jan 2:00 pm </span>
                            </div>
                            <!-- /.direct-chat-infos -->
                            <img
                              class="direct-chat-img"
                              src="./assets/img/user1-128x128.jpg"
                              alt="message user image"
                            />
                            <!-- /.direct-chat-img -->
                            <div class="direct-chat-text">
                              Is this template really for free? That's unbelievable!
                            </div>
                            <!-- /.direct-chat-text -->
                          </div>
                          <!-- /.direct-chat-msg -->
                          <!-- Message to the end -->
                          <div class="direct-chat-msg end">
                            <div class="direct-chat-infos clearfix">
                              <span class="direct-chat-name float-end"> Sarah Bullock </span>
                              <span class="direct-chat-timestamp float-start">
                                23 Jan 2:05 pm
                              </span>
                            </div>
                            <!-- /.direct-chat-infos -->
                            <img
                              class="direct-chat-img"
                              src="./assets/img/user3-128x128.jpg"
                              alt="message user image"
                            />
                            <!-- /.direct-chat-img -->
                            <div class="direct-chat-text">You better believe it!</div>
                            <!-- /.direct-chat-text -->
                          </div>
                          <!-- /.direct-chat-msg -->
                          <!-- Message. Default to the start -->
                          <div class="direct-chat-msg">
                            <div class="direct-chat-infos clearfix">
                              <span class="direct-chat-name float-start"> Alexander Pierce </span>
                              <span class="direct-chat-timestamp float-end"> 23 Jan 5:37 pm </span>
                            </div>
                            <!-- /.direct-chat-infos -->
                            <img
                              class="direct-chat-img"
                              src="./assets/img/user1-128x128.jpg"
                              alt="message user image"
                            />
                            <!-- /.direct-chat-img -->
                            <div class="direct-chat-text">
                              Working with AdminLTE on a great new app! Wanna join?
                            </div>
                            <!-- /.direct-chat-text -->
                          </div>
                          <!-- /.direct-chat-msg -->
                          <!-- Message to the end -->
                          <div class="direct-chat-msg end">
                            <div class="direct-chat-infos clearfix">
                              <span class="direct-chat-name float-end"> Sarah Bullock </span>
                              <span class="direct-chat-timestamp float-start">
                                23 Jan 6:10 pm
                              </span>
                            </div>
                            <!-- /.direct-chat-infos -->
                            <img
                              class="direct-chat-img"
                              src="./assets/img/user3-128x128.jpg"
                              alt="message user image"
                            />
                            <!-- /.direct-chat-img -->
                            <div class="direct-chat-text">I would love to.</div>
                            <!-- /.direct-chat-text -->
                          </div>
                          <!-- /.direct-chat-msg -->
                        </div>
                        <!-- /.direct-chat-messages-->
                        <!-- Contacts are loaded here -->
                        <div class="direct-chat-contacts">
                          <ul class="contacts-list">
                            <li>
                              <a href="#">
                                <img
                                  class="contacts-list-img"
                                  src="./assets/img/user1-128x128.jpg"
                                  alt="User Avatar"
                                />
                                <div class="contacts-list-info">
                                  <span class="contacts-list-name">
                                    Count Dracula
                                    <small class="contacts-list-date float-end"> 2/28/2023 </small>
                                  </span>
                                  <span class="contacts-list-msg">
                                    How have you been? I was...
                                  </span>
                                </div>
                                <!-- /.contacts-list-info -->
                              </a>
                            </li>
                            <!-- End Contact Item -->
                            <li>
                              <a href="#">
                                <img
                                  class="contacts-list-img"
                                  src="./assets/img/user7-128x128.jpg"
                                  alt="User Avatar"
                                />
                                <div class="contacts-list-info">
                                  <span class="contacts-list-name">
                                    Sarah Doe
                                    <small class="contacts-list-date float-end"> 2/23/2023 </small>
                                  </span>
                                  <span class="contacts-list-msg"> I will be waiting for... </span>
                                </div>
                                <!-- /.contacts-list-info -->
                              </a>
                            </li>
                            <!-- End Contact Item -->
                            <li>
                              <a href="#">
                                <img
                                  class="contacts-list-img"
                                  src="./assets/img/user3-128x128.jpg"
                                  alt="User Avatar"
                                />
                                <div class="contacts-list-info">
                                  <span class="contacts-list-name">
                                    Nadia Jolie
                                    <small class="contacts-list-date float-end"> 2/20/2023 </small>
                                  </span>
                                  <span class="contacts-list-msg"> I'll call you back at... </span>
                                </div>
                                <!-- /.contacts-list-info -->
                              </a>
                            </li>
                            <!-- End Contact Item -->
                            <li>
                              <a href="#">
                                <img
                                  class="contacts-list-img"
                                  src="./assets/img/user5-128x128.jpg"
                                  alt="User Avatar"
                                />
                                <div class="contacts-list-info">
                                  <span class="contacts-list-name">
                                    Nora S. Vans
                                    <small class="contacts-list-date float-end"> 2/10/2023 </small>
                                  </span>
                                  <span class="contacts-list-msg"> Where is your new... </span>
                                </div>
                                <!-- /.contacts-list-info -->
                              </a>
                            </li>
                            <!-- End Contact Item -->
                            <li>
                              <a href="#">
                                <img
                                  class="contacts-list-img"
                                  src="./assets/img/user6-128x128.jpg"
                                  alt="User Avatar"
                                />
                                <div class="contacts-list-info">
                                  <span class="contacts-list-name">
                                    John K.
                                    <small class="contacts-list-date float-end"> 1/27/2023 </small>
                                  </span>
                                  <span class="contacts-list-msg"> Can I take a look at... </span>
                                </div>
                                <!-- /.contacts-list-info -->
                              </a>
                            </li>
                            <!-- End Contact Item -->
                            <li>
                              <a href="#">
                                <img
                                  class="contacts-list-img"
                                  src="./assets/img/user8-128x128.jpg"
                                  alt="User Avatar"
                                />
                                <div class="contacts-list-info">
                                  <span class="contacts-list-name">
                                    Kenneth M.
                                    <small class="contacts-list-date float-end"> 1/4/2023 </small>
                                  </span>
                                  <span class="contacts-list-msg"> Never mind I found... </span>
                                </div>
                                <!-- /.contacts-list-info -->
                              </a>
                            </li>
                            <!-- End Contact Item -->
                          </ul>
                          <!-- /.contacts-list -->
                        </div>
                        <!-- /.direct-chat-pane -->
                      </div>
                      <!-- /.card-body -->
                      <div class="card-footer">
                        <form action="#" method="post">
                          <div class="input-group">
                            <input
                              type="text"
                              name="message"
                              placeholder="Type Message ..."
                              class="form-control"
                            />
                            <span class="input-group-append">
                              <button type="button" class="btn btn-warning">Send</button>
                            </span>
                          </div>
                        </form>
                      </div>
                      <!-- /.card-footer-->
                    </div>
                    <!-- /.direct-chat -->

                  </div>
                  <!-- /.col -->
                  <div class="col-md-6">

                    <!-- USERS LIST -->
                    <div class="card">
                      <div class="card-header">
                        <h3 class="card-title">Latest Members</h3>
                        <div class="card-tools">
                          <span class="badge text-bg-danger"> 8 New Members </span>
                          <button
                            type="button"
                            class="btn btn-tool"
                            data-lte-toggle="card-collapse"
                          >
                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                          </button>
                          <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                            <i class="bi bi-x-lg"></i>
                          </button>
                        </div>
                      </div>
                      <!-- /.card-header -->
                      <div class="card-body p-0">
                        <div class="row text-center m-1">
                          <div class="col-3 p-2">
                            <img
                              class="img-fluid rounded-circle"
                              src="./assets/img/user1-128x128.jpg"
                              alt="User Image"
                            />
                            <a
                              class="btn fw-bold fs-7 text-secondary text-truncate w-100 p-0"
                              href="#"
                            >
                              Alexander Pierce
                            </a>
                            <div class="fs-8">Today</div>
                          </div>
                          <div class="col-3 p-2">
                            <img
                              class="img-fluid rounded-circle"
                              src="./assets/img/user1-128x128.jpg"
                              alt="User Image"
                            />
                            <a
                              class="btn fw-bold fs-7 text-secondary text-truncate w-100 p-0"
                              href="#"
                            >
                              Norman
                            </a>
                            <div class="fs-8">Yesterday</div>
                          </div>
                          <div class="col-3 p-2">
                            <img
                              class="img-fluid rounded-circle"
                              src="./assets/img/user7-128x128.jpg"
                              alt="User Image"
                            />
                            <a
                              class="btn fw-bold fs-7 text-secondary text-truncate w-100 p-0"
                              href="#"
                            >
                              Jane
                            </a>
                            <div class="fs-8">12 Jan</div>
                          </div>
                          <div class="col-3 p-2">
                            <img
                              class="img-fluid rounded-circle"
                              src="./assets/img/user6-128x128.jpg"
                              alt="User Image"
                            />
                            <a
                              class="btn fw-bold fs-7 text-secondary text-truncate w-100 p-0"
                              href="#"
                            >
                              John
                            </a>
                            <div class="fs-8">12 Jan</div>
                          </div>
                          <div class="col-3 p-2">
                            <img
                              class="img-fluid rounded-circle"
                              src="./assets/img/user2-160x160.jpg"
                              alt="User Image"
                            />
                            <a
                              class="btn fw-bold fs-7 text-secondary text-truncate w-100 p-0"
                              href="#"
                            >
                              Alexander
                            </a>
                            <div class="fs-8">13 Jan</div>
                          </div>
                          <div class="col-3 p-2">
                            <img
                              class="img-fluid rounded-circle"
                              src="./assets/img/user5-128x128.jpg"
                              alt="User Image"
                            />
                            <a
                              class="btn fw-bold fs-7 text-secondary text-truncate w-100 p-0"
                              href="#"
                            >
                              Sarah
                            </a>
                            <div class="fs-8">14 Jan</div>
                          </div>
                          <div class="col-3 p-2">
                            <img
                              class="img-fluid rounded-circle"
                              src="./assets/img/user4-128x128.jpg"
                              alt="User Image"
                            />
                            <a
                              class="btn fw-bold fs-7 text-secondary text-truncate w-100 p-0"
                              href="#"
                            >
                              Nora
                            </a>
                            <div class="fs-8">15 Jan</div>
                          </div>
                          <div class="col-3 p-2">
                            <img
                              class="img-fluid rounded-circle"
                              src="./assets/img/user3-128x128.jpg"
                              alt="User Image"
                            />
                            <a
                              class="btn fw-bold fs-7 text-secondary text-truncate w-100 p-0"
                              href="#"
                            >
                              Nadia
                            </a>
                            <div class="fs-8">15 Jan</div>
                          </div>
                        </div>
                        <!-- /.users-list -->
                      </div>
                      <!-- /.card-body -->
                      <div class="card-footer text-center">
                        <a
                          href="javascript:"
                          class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                          >View All Users</a
                        >
                      </div>
                      <!-- /.card-footer -->
                    </div>
                    <!-- /.card -->

                  </div>
                  <!-- /.col -->
                </div>
                <!--end::Row-->
                <!--begin::Latest Order Widget-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Latest Hiring Post</h3>
                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table m-0">
                        <thead>
                          <tr>
                            <th>Hiring ID</th>
                            <th>Job Title</th>
                            <th>City</th>
                            <th>Apply Request</th>
                          </tr>
                        </thead>
                        <tbody>

                        <?php
                          $query = "SELECT * FROM hiring ORDER BY date ASC LIMIT 10";
                          $result = $conn->query($query);

                          if($result) {
                            $count=0;
                            foreach($result as $row) {
                              $hiring_id = $row['hiring_id'];
                              $job_title = $row['job_title'];
                              $city = $row['city'];
                              $badge_classes = ['text-bg-warning', 'text-bg-success', 'text-bg-danger', 'text-bg-info'];
                              $badge_class = $badge_classes[array_rand($badge_classes)];
                              $count++; //this is for chart

                              switch ($count) {
                                  case 1:
                                      $badge_class = 'text-bg-success';
                                      break;
                                  case 2:
                                      $badge_class = 'text-bg-warning';
                                      break;
                                  case 3:
                                      $badge_class = 'text-bg-danger';
                                      break;
                                  case 4:
                                      $badge_class = 'text-bg-info';
                                      break;
                                  case 5:
                                      $badge_class = 'text-bg-secondary';
                                      break;
                                  case 6:
                                      $badge_class = 'text-bg-success';
                                      break;
                                  case 7:
                                      $badge_class = 'text-bg-warning';
                                      break;
                                  case 8:
                                      $badge_class = 'text-bg-danger';
                                      break;
                                  case 9:
                                      $badge_class = 'text-bg-info';
                                      break;
                                  case 10:
                                      $badge_class = 'text-bg-secondary';
                                      break;
                              }

                              echo <<<HTML
                                <tr>
                                  <td>
                                    <a
                                      href="pages/examples/invoice.html"
                                      class="link-primary link-offset-2 link-underline-opacity-25 link-underline-opacity-100-hover"
                                      >$hiring_id</a
                                    >
                                  </td>
                                  <td>$job_title</td>
                                  <td><span class="badge $badge_class"> $city </span></td>
                                  <td><div id="table-sparkline-$count"></div></td>
                                </tr>
                              HTML;

                            }
                            
                          }

                        ?>
        
                        </tbody>
                      </table>
                    </div>
                    <!-- /.table-responsive -->
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer clearfix">
                    <a href="javascript:void(0)" class="btn btn-sm btn-primary float-start">
                      Create Hiring Post
                    </a>
                    <a href="javascript:void(0)" class="btn btn-sm btn-secondary float-end">
                      View All Hiring Post
                    </a>
                  </div>
                  <!-- /.card-footer -->
                </div>
                <!-- /.card -->
              </div>
              
              <!-- /.col -->
    <!-- all apply details approve or not  -->
              <div class="col-md-4">
                <!-- Info Boxes Style 2 -->
                <div class="info-box mb-3 text-bg-warning">
                  <span class="info-box-icon"> <i class="bi bi-tag-fill"></i> </span>
                  <div class="info-box-content">
                    <span class="info-box-text">Total Hiring Post</span>
                    <span class="info-box-number"><?= $hiring_post_number ?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
                <div class="info-box mb-3 text-bg-success">
                  <span class="info-box-icon"> <i class="bi bi-hourglass-split"></i> </span>
                  <div class="info-box-content">
                    <span class="info-box-text">Pending Apply Request</span>
                    <span class="info-box-number"><?= $pending_apply_request_number ?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
                <div class="info-box mb-3 text-bg-info">
                  <span class="info-box-icon"> <i class="bi bi-hand-thumbs-up-fill"></i> </span>
                  <div class="info-box-content">
                    <span class="info-box-text">Approve Apply Request</span>
                    <span class="info-box-number"><?= $approve_apply_request_number ?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
                <div class="info-box mb-3 text-bg-danger">
                  <span class="info-box-icon"> <i class="bi bi-ban-fill"></i> </span>
                  <div class="info-box-content">
                    <span class="info-box-text">Rejected Apply Request</span>
                    <span class="info-box-number"><?= $reject_apply_request_number ?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
    <!-- city chart  -->
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">Jobs in Which City</h3>
                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button type="button" class="btn btn-tool" data-lte-toggle="card-remove">
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <!--begin::Row-->
                    <div class="row">
                      <div class="col-12"><div id="pie-chart"></div></div>
                      <!-- /.col -->
                    </div>
                    <!--end::Row-->
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer p-0">
                    <ul class="nav nav-pills flex-column">
                      <li class="nav-item">
                        <a href="" class="nav-link">
                          United States of America
                          <span class="float-end text-danger">
                            <i class="bi bi-arrow-down fs-7"></i>
                            0%
                          </span>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a href="" class="nav-link">
                          India
                          <span class="float-end text-success">
                            <i class="bi bi-arrow-up fs-7"></i> 100%
                          </span>
                        </a>
                      </li>
                      <li class="nav-item">
                        <a href="" class="nav-link">
                          China
                          <span class="float-end text-danger">
                            <i class="bi bi-arrow-down fs-7"></i> 0%
                          </span>
                        </a>
                      </li>
                    </ul>
                  </div>
                  <!-- /.footer -->
                </div>
                <!-- /.card -->
              
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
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
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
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
      document.addEventListener('DOMContentLoaded', function () {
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
    <!--end::OverlayScrollbars Configure-->
    <!-- OPTIONAL SCRIPTS -->
    <!-- apexcharts -->
    <script
      src="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.min.js"
      integrity="sha256-+vh8GkaU7C9/wbSLIcwq82tQ2wTf44aOHA8HlBMwRI8="
      crossorigin="anonymous"
    ></script>
    <script>
      // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
      // IT'S ALL JUST JUNK FOR DEMO
      // ++++++++++++++++++++++++++++++++++++++++++

      /* apexcharts
       * -------
       * Here we will create a few charts using apexcharts
       */

      //-----------------------
      // - MONTHLY SALES CHART -
      //-----------------------

      const sales_chart_options = {
        series: [
          {
            name: 'Company Account',
            data: [42, 63, 36, 19, 59, 119, 98],
          },
          {
            name: 'Jobseeker',
            data: [65, 159, 80, 181, 256, 55, 340],
          },
        ],
        chart: {
          height: 180,
          type: 'area',
          toolbar: {
            show: false,
          },
        },
        legend: {
          show: false,
        },
        colors: ['#0d6efd', '#20c997'],
        dataLabels: {
          enabled: false,
        },
        stroke: {
          curve: 'smooth',
        },
        xaxis: {
          type: 'datetime',
          categories: [
            '2025-01-01',
            '2025-02-01',
            '2025-03-01',
            '2025-04-01',
            '2025-05-01',
            '2025-06-01',
            '2025-07-01',
          ],
        },
        tooltip: {
          x: {
            format: 'MMMM yyyy',
          },
        },
      };

      const sales_chart = new ApexCharts(
        document.querySelector('#sales-chart'),
        sales_chart_options,
      );
      sales_chart.render();

      //---------------------------
      // - END MONTHLY SALES CHART -
      //---------------------------

      function createSparklineChart(selector, data) {
        const options = {
          series: [{ data }],
          chart: {
            type: 'line',
            width: 150,
            height: 30,
            sparkline: {
              enabled: true,
            },
          },
          colors: ['var(--bs-primary)'],
          stroke: {
            width: 2,
          },
          tooltip: {
            fixed: {
              enabled: false,
            },
            x: {
              show: false,
            },
            y: {
              title: {
                formatter() {
                  return '';
                },
              },
            },
            marker: {
              show: false,
            },
          },
        };

        const chart = new ApexCharts(document.querySelector(selector), options);
        chart.render();
      }

      const table_sparkline_1_data = [25, 66, 41, 89, 63, 25, 44, 12, 36, 9, 54];
      const table_sparkline_2_data = [12, 56, 21, 39, 73, 45, 64, 52, 36, 59, 44];
      const table_sparkline_3_data = [15, 46, 21, 59, 33, 15, 34, 42, 56, 19, 64];
      const table_sparkline_4_data = [30, 56, 31, 69, 43, 35, 24, 32, 46, 29, 64];
      const table_sparkline_5_data = [20, 76, 51, 79, 53, 35, 54, 22, 36, 49, 64];
      const table_sparkline_6_data = [5, 36, 11, 69, 23, 15, 14, 42, 26, 19, 44];
      const table_sparkline_7_data = [12, 56, 21, 39, 73, 45, 64, 52, 36, 59, 74];
      const table_sparkline_8_data = [15, 26, 33, 30, 79, 25, 44, 62, 35, 54, 70];
      const table_sparkline_9_data = [13, 58, 29, 49, 77, 35, 74, 82, 39, 50, 64];
      const table_sparkline_10_data = [22, 71, 31, 34, 3, 45, 64, 52, 31, 49, 84];

      createSparklineChart('#table-sparkline-1', table_sparkline_1_data);
      createSparklineChart('#table-sparkline-2', table_sparkline_2_data);
      createSparklineChart('#table-sparkline-3', table_sparkline_3_data);
      createSparklineChart('#table-sparkline-4', table_sparkline_4_data);
      createSparklineChart('#table-sparkline-5', table_sparkline_5_data);
      createSparklineChart('#table-sparkline-6', table_sparkline_6_data);
      createSparklineChart('#table-sparkline-7', table_sparkline_7_data);
      createSparklineChart('#table-sparkline-8', table_sparkline_8_data);
      createSparklineChart('#table-sparkline-9', table_sparkline_9_data);
      createSparklineChart('#table-sparkline-10', table_sparkline_10_data);

      //-------------
      // - PIE CHART -
      //-------------

      const pie_chart_options = {
        series: [<?= $hiring_post_surat ?>, <?= $hiring_post_Mumbai ?>, <?= $hiring_post_Ahmedabad ?>, <?= $hiring_post_Delhi ?>, <?= $hiring_post_Chennai ?>, <?= $hiring_post_Bengaluru ?>],
        chart: {
          type: 'donut',
        },
        labels: ['Surat', 'Mumbai', 'Ahemedabad', 'Delhi', 'Chennai', 'Bengaluru'],
        dataLabels: {
          enabled: false,
        },
        colors: ['#0d6efd', '#20c997', '#ffc107', '#d63384', '#6f42c1', '#adb5bd'],
      };

      const pie_chart = new ApexCharts(document.querySelector('#pie-chart'), pie_chart_options);
      pie_chart.render();

      //-----------------
      // - END PIE CHART -
      //-----------------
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

    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
