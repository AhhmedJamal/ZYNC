<?php
include_once __DIR__ . '/../config.php';
require_once "../helper/auth.php";
?>
<!DOCTYPE html>
<html lang="ar" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogIn</title>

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
                    <h1 class="signin-title">LOG IN</h1>
                    <p class="signin-subtitle">Enter your credentials to access your account</p>
                </div>

                <!-- Register Form -->
                <form id="registerForm" action="../helper/auth.php" method="POST">
                    <input type="hidden" name="action" value="register">
                    <!-- Name Field -->
                    <div class="mb-1">
                        <label for="name" class="form-label">Name</label>
                        <input
                            type="text"
                            class="form-control"
                            id="name"
                            name="name"
                            value="<?= $old["name"] ?? '' ?>"
                            placeholder="Enter your name">
                    </div>
                    <span style="color:red"><?= $error["name"] ?? '' ?></span>

                    <!-- Email Field -->
                    <div class="mb-1">
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="text"
                            class="form-control"
                            id="email"
                            name="email"
                            value="<?= $old["email"] ?? '' ?>"
                            placeholder="Enter your email">
                    </div>
                    <span style="color:red"><?= $error["email"] ?? '' ?></span>
                    <!-- Email Field -->
                    <div class="mb-1 justify-content-between gap-1 d-flex">
                        <div class="col-3">
                            <label for="age" class="form-label">Age</label>
                            <input
                                type="number"
                                class="form-control"
                                id="age"
                                name="age"
                                min="0"
                                value="<?= $old["age"] ?? '' ?>"
                                placeholder="Enter your Age">
                            <span style="color:red"><?= $error["age"] ?? '' ?></span>
                        </div>
                        <div class="col-9">
                            <label for="Phone" class="form-label">Phone</label>
                            <input
                                type="tel"
                                class="form-control"
                                id="Phone"
                                value="<?= $old["phone"] ?? '' ?>"
                                name="phone"
                                placeholder="Enter your Phone">
                            <span style="color:red"><?= $error["phone"] ?? '' ?></span>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="mb-1">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter your password">
                        <span style="color:red"><?= $error["password"] ?? '' ?></span>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="mb-1">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input
                            type="password"
                            class="form-control"
                            id="confirmPassword"
                            name="confirmPassword"
                            placeholder="Enter your confirm password">
                    </div>

                    <!-- Log In Button -->
                    <button type="submit" class="btn btn-signin mt-2">Sigin Up</button>

                    <!-- Switch to Sign In -->
                    <div class="switch-page">
                        Already have an account? <a href="<?= BASE_URL ?>login.php">Sign In</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>