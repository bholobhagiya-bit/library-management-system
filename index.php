<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Reset session if already logged in
if ($_SESSION['login'] != '') {
    $_SESSION['login'] = '';
}

if (isset($_POST['login'])) {
    $email = $_POST['emailid'];
    $password = md5($_POST['password']);

    $sql = "SELECT EmailId, Password, StudentId, Status FROM students WHERE EmailId=:email and Password=:password";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {
        foreach ($results as $result) {
            $_SESSION['stdid'] = $result->StudentId;

            if ($result->Status == 1) {
                $_SESSION['login'] = $_POST['emailid'];
                echo "<script>document.location ='dashboard.php';</script>";
            } else {
                $msg = "Your account has been blocked. Please contact the admin.";
                $alertType = "danger";
            }
        }
    } else {
        $msg = "Invalid Email or Password!";
        $alertType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="User Login - Library Management System" />
    <meta name="author" content="" />
    <title>Library Management System | User Login</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FONT AWESOME -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- CUSTOM STYLE -->
    <style>
     body {
    background: linear-gradient(135deg, #6e8efb, #a777e3);
    font-family: 'Poppins', sans-serif;
}

.login-container {
    max-width: 420px;
    margin: 60px auto;
    padding: 30px;
    background: #fff;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    border-radius: 15px;
    animation: fadeIn 0.7s ease-in-out;
}

.login-container h3 {
    text-align: center;
    color: #333;
    margin-bottom: 15px;
    font-weight: bold;
}

.login-container p {
    text-align: center;
    color: #666;
    margin-bottom: 20px;
}

.form-control {
    height: 45px;
    font-size: 15px;
    border-radius: 10px;
}

/* 🔹 Fixed Custom Login Button */
.btn-login {
    background: linear-gradient(135deg, #6e8efb, #a777e3) !important;
    border: none !important;
    width: 100%;
    height: 45px;
    color: white !important;
    font-size: 16px;
    font-weight: bold;
    border-radius: 10px;
    transition: all 0.3s ease-in-out;
    box-shadow: 0px 4px 10px rgba(110, 142, 251, 0.4);
    cursor: pointer;
}

/* Hover Effect */
.btn-login:hover {
    background: linear-gradient(135deg, #5b76e5, #905ee3) !important;
    box-shadow: 0px 6px 16px rgba(91, 118, 229, 0.6);
    transform: scale(1.05);
}

/* Extra Links */
.extra-links {
    text-align: center;
    margin-top: 10px;
}

.extra-links a {
    text-decoration: none;
    color: #6e8efb;
    font-weight: bold;
}

.extra-links a:hover {
    color: #5b76e5;
}

/* Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

    </style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="container">
    <div class="login-container">
        <h3><i class="fa-solid fa-user-circle"></i> User Login</h3>
        <p>Access your library account</p>

        <!-- ALERT MESSAGES -->
        <?php if (!empty($msg)) { ?>
            <div class="alert alert-<?php echo $alertType; ?> text-center" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo $msg; ?>
            </div>
        <?php } ?>

        <form method="post" role="form">
            <div class="mb-3">
                <label class="form-label"><i class="fa-solid fa-envelope"></i> Email Address</label>
                <input type="email" name="emailid" class="form-control" placeholder="Enter your email" required autocomplete="off">
            </div>

            <div class="mb-3">
                <label class="form-label"><i class="fa-solid fa-lock"></i> Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required autocomplete="off">
                <div class="mt-2">
                    <a href="user-forgot-password.php" style="font-size: 14px;">Forgot Password?</a>
                </div>
            </div>

           <button type="submit" name="login" class="btn btn-login">
    <i class="fa-solid fa-right-to-bracket"></i> Login
</button>


            <div class="extra-links mt-3">
                <p>Not registered yet? <a href="signup.php">Create an account</a></p>
            </div>
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
