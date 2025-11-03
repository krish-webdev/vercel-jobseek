<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Naukri Header Clone</title>
  <link rel="stylesheet" href="./public/header.css" />
</head>

<body>

  <?php 
    if(isset($_SESSION['user'])) {
      $user_id = $_SESSION['user']['user_id'];
    }
  ?>

  <header class="navbar">
  <div class="container">
    <div class="navbar-left">
      <a href="./">
        <img src="./img/logo.svg" alt="Naukri Logo" class="logo-header" />
      </a>
      <nav class="nav-links">
        
        <a href="?jobs=true">Jobs</a>
        <a href="?company=true">Companies</a>
        <a href="#">Services</a>

        <?php
        if (isset($_SESSION['user']) && $_SESSION['user']['role']=="company_recruiter") {
        ?>
          <a href="?hiring=true">Hiring</a>
        <?php } ?>

        <?php
        if (isset($_SESSION['user']) && $_SESSION['user']['role']=="job_seeker") {
        ?>
          <a href="?apply-status=true">Apply Status</a>
        <?php } ?>

      </nav>
    </div>
    <div class="navbar-right">
    <?php
      if(isset($_SESSION['user'])) {
        $profile_img = (isset($_SESSION['user']['profile_img']) && $_SESSION['user']['profile_img']!='0') ? $_SESSION['user']['profile_img'] : './img/profile/profile.svg';
    ?>
      <!-- <a href='./server/server.php?logout=true' name="logout" class="orange-outline-btn" style="text-decoration: none;">Logout</a> -->
      <a href='?profile=true' > <img class='profile-header' src="<?= $profile_img ?>" alt="profile"> </a>
    <?php } ?>

    <?php 
      if(!isset($_SESSION['user'])) {
    ?>
      <a href="?login=true" class="blue-outline-btn">Login</a>
      <a href="?register=true" class="orange-btn">Register</a>
    <?php } ?>
    

    </div>
    </div>
  </header>
</body>

</html>