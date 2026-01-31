<?php
require_once __DIR__ . '/../helper/auth.php';
include_once __DIR__ . '/../config.php';

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="col-auto col-md-2 col-xl-2 px-sm-2 px-0" style="background-color: #F2EAE1;">
    <div class="d-flex flex-column align-items-center align-items-sm-start px-1 pt-2 min-vh-100">

        <!-- Logo -->
        <a href="<?= BASE_URL ?>index.php" class="d-flex align-items-center pb-3 mb-md-0 me-md-auto text-decoration-none">
            <div class="logo-container">
                <div class="logo-line"></div>
                <div class="logo-text">ZYNC SYSTEM</div>
            </div>
        </a>

        <!-- User -->
        <div class="d-flex flex-column align-items-center text-decoration-none mb-3">
            <img src="http://avatars.githubusercontent.com/u/81833844?s=400"
                width="100" height="100" class="rounded-circle">
            <span class="d-none d-sm-inline mx-1 fw-bold">Ahmed Jamal</span>
        </div>

        <!-- Menu -->
        <ul class="nav nav-pills flex-column mb-sm-auto mb-0 w-100" id="menu">

            <li class="nav-item">
                <a href="/Zync/"
                    class="nav-link <?= $currentPage == 'index.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-house"></i>
                    <span class="ms-2 d-none d-sm-inline">Home</span>
                </a>
            </li>
            <?php if ($is_login) { ?>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>products.php"
                        class="nav-link <?= $currentPage == 'products.php' ? 'active' : '' ?>">
                        <i class="fa-solid fa-boxes-stacked"></i>
                        <span class="ms-2 d-none d-sm-inline">Products</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>orders.php"
                        class="nav-link <?= $currentPage == 'orders.php' ? 'active' : '' ?>">
                        <i class="fa-solid fa-receipt"></i>
                        <span class="ms-2 d-none d-sm-inline">Orders</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= BASE_URL ?>customers.php"
                        class="nav-link <?= $currentPage == 'customers.php' ? 'active' : '' ?>">
                        <i class="fa-solid fa-users"></i>
                        <span class="ms-2 d-none d-sm-inline">Customers</span>
                    </a>
                </li>
            <?php } ?>
        </ul>

        <hr class="w-100">

        <!-- Auth -->
        <ul class="nav nav-pills flex-column w-100">
            <?php if (!$is_login) { ?>
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>login.php" class="nav-link">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span class="ms-2 d-none d-sm-inline">Login</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>register.php" class="nav-link">
                        <i class="fa-solid fa-user-plus"></i>
                        <span class="ms-2 d-none d-sm-inline">Register</span>
                    </a>
                </li>
            <?php } ?>
            <?php if ($is_login) { ?>
                <li class="nav-item">
                    <a href="<?= BASE_URL ?>logout.php" class="nav-link">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span class="ms-2 d-none d-sm-inline">logout</span>
                    </a>
                </li>
            <?php } ?>

        </ul>

    </div>
</div>

<style>
    :root {
        --zync-primary: #fdb528;
        --zync-secondary: #fbab18;
        --zync-dark: #1a1a1a;
        --zync-gray: #6b6b6b;
    }

    ul,
    li {

        width: 100%;
    }

    i {
        width: 20px;
        text-align: center;
    }

    .nav-link {
        color: black !important;
        padding-inline: 4px;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .nav-link.active {
        color: white !important;
        background-color: #FEAF00 !important;
    }

    .nav-link:hover {
        color: white !important;
        background-color: #feae0045 !important;
    }


    .logo-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 16px;
    }

    .logo-line {
        width: 4px;
        height: 28px;
        background: linear-gradient(180deg,
                var(--zync-primary) 0%,
                var(--zync-secondary) 100%);
        border-radius: 2px;
    }

    .logo-text {
        font-size: 18px;
        font-weight: 700;
        color: var(--zync-dark);
        letter-spacing: 0.5px;
    }
</style>
<script>
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function() {
            document.querySelectorAll('.nav-link')
                .forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>