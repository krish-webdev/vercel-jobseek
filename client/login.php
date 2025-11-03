<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Naukri Registration</title>
    <link rel="stylesheet" href="./public/login.css" />
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>

    <?php
        if(isset($_COOKIE['username'])) {
            echo $_COOKIE['username'];
        }
    ?>

    <header class="navbar">
        <div class="navbar-left">
            <a href="./">
                <img src="./img/logo.svg" alt="Naukri Logo" class="logo" />
            </a>
        </div>
        <div class="navbar-right">
            <p class="login-text">
                Have not an account? <a href="?register=true">Register</a> here
            </p>

        </div>
    </header>


    <div class="container">
        <div class="row">

            <div class="col-4">
                <div class="left-panel">
                    <div class="info-card">
                        <img src="./img/login/illustration.png" alt="Illustration" class="illustration" />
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
                    <h2>Login to your Naukri profile</h2>
                    <p class="sub-heading">Search & apply to jobs from India’s No.1 Job Site</p>

                    <form action="./server/server.php" method="post">

                    <?php if (isset($_GET['error']) && $_GET['error'] == 'invalid'): ?>
                        <div class="error-message">
                            Incorrect email or password. Please try again.
                        </div>
                    <?php endif; ?>


                        <div class="form-group">
                            <label for="email">Email ID <span class="required">*</span></label>
                            <input type="email" id="email" name="email" placeholder="Tell us your Email ID" value="<?php echo isset($_COOKIE['email']) ? $_COOKIE['email'] : ""; ?>" />
                        </div>

                        <div class="form-group">
                            <label for="password">Password <span class="required">*</span></label>
                            <input type="password" id="password" name="password" placeholder="(Minimum 6 characters)" value="<?php echo isset($_COOKIE['password']) ? $_COOKIE['password'] : ""; ?>" />
                        </div>

                        <div class="form-group">                        
                            <label for="remember"> <input type="checkbox" name="remember" id="remember" value="1" checked> remember me</label>
                        </div>

                        <button type="submit" class="blue-btn" id="loginBtn" name="loginBtn">Login</button>
                    </form>

                    <p class="login">Create an account for free! <a href="?register=true">Register here</a></p>
                </main>

            </div>
        </div>
    </div>


    <!-- spacer -->
    <div style="margin-bottom: 40px;"></div>




</body>

</html>