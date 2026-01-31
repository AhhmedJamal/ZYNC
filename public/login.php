<?php include_once __DIR__ . '/../config.php';
require_once "../helper/auth.php";

?>
<!DOCTYPE html>
<html lang="ar" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZYNC SYSTEM - Sign In</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/style.css" rel="stylesheet">

</head>

<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="login-card-body">
                <!-- Header -->
                <div class="text-center mb-4">
                    <div class="logo-container">
                        <div class="logo-line"></div>
                        <div class="logo-text">ZYNC SYSTEM</div>
                    </div>
                    <h1 class="signin-title">SIGN IN</h1>
                    <p class="signin-subtitle">Enter your credentials to access your account</p>
                </div>

                <!-- Login Form -->
                <form id="loginForm" action="../helper/auth.php" method="POST">
                    <input type="hidden" name="action" value="login">
                    <!-- Email Field -->
                    <div class="mb-1">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="text"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="Enter your email"
                            value="<?= $old["email"] ?? '' ?>"
                            >
                    </div>
                    <span style="color:red"><?= $error["email"] ?? '' ?></span>
                    <!-- Password Field -->
                    <div class="mb-1">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter your password">
                    </div>
                    <span style="color:red"><?= $error["password"] ?? '' ?></span>
                    <!-- Sign In Button -->
                    <button type="submit" class="btn btn-signin mt-2">Sign In</button>

                    <!-- Switch to Register -->
                    <div class="switch-page">
                        Don't have an account? <a href="<?= BASE_URL ?>register.php">Register</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>