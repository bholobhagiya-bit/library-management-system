<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">

        <style>
            body {
                background-color: #f4f7fa;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }
            .navbar {
                background: linear-gradient(135deg, #4e54c8, #00c6ff);
                box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            }
            .navbar-brand {
                font-weight: 700;
                font-size: 1.5rem;
                color: #fff !important;
            }
            .nav-link {
                color: #fff !important;
                font-weight: 500;
                margin-right: 15px;
                transition: color 0.3s;
            }
            .nav-link:hover,
            .nav-link.active {
                color: #ffe600 !important;
            }
            .btn-logout {
                background: #ff4d4d;
                color: #fff !important;
                padding: 6px 15px;
                border-radius: 8px;
                text-decoration: none;
                transition: 0.3s;
            }
            .btn-logout:hover {
                background: #e60000;
            }
        </style>

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <span class="fw-bold text-uppercase">Library Management System</span>
        </a>

        <!-- Toggler -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <?php if (!empty($_SESSION['login'])) { ?>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                            <i class="fa fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'issued-books.php' ? 'active' : ''; ?>" href="issued-books.php">
                            <i class="fa fa-book"></i> Issued Books
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-user"></i> Account
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                            <li><a class="dropdown-item" href="my-profile.php"><i class="fa fa-id-card"></i> My Profile</a></li>
                            <li><a class="dropdown-item" href="change-password.php"><i class="fa fa-key"></i> Change Password</a></li>
                        </ul>
                    </li>
                    <li class="nav-item ms-2">
                        <a href="logout.php" class="btn-logout">
                            <i class="fa fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            <?php } else { ?>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'Home.php' ? 'active' : ''; ?>" href="Home.php">
                            <i class="fa fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">
                            <i class="fa fa-sign-in-alt"></i> User Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'signup.php' ? 'active' : ''; ?>" href="signup.php">
                            <i class="fa fa-user-plus"></i> User Signup
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'adminlogin.php' ? 'active' : ''; ?>" href="adminlogin.php">
                            <i class="fa fa-user-shield"></i> Admin Login
                        </a>
                    </li>
                </ul>
            <?php } ?>
        </div>
    </div>
</nav>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
