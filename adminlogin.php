<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Reset session if already logged in
if (isset($_SESSION['alogin']) && $_SESSION['alogin'] != '') {
    $_SESSION['alogin'] = '';
}

$msg = "";
if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Uncomment this line if your DB stores MD5 passwords
    // $password = md5($password);

    $sql = "SELECT id, UserName, Password FROM admin 
            WHERE UserName = :username AND Password = :password LIMIT 1";
    $query = $dbh->prepare($sql);
    $query->bindParam(':username', $username, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        $_SESSION['alogin'] = $result['UserName'];
        echo "<script>document.location = 'admin/dashboard.php';</script>";
        exit();
    } else {
        $msg = "Invalid Username or Password!";
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Admin Login | Online Library</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            font-family: 'Poppins', sans-serif;
        }
        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 90vh;
            padding: 15px;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 30px;
            background: #fff;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            animation: fadeIn 0.7s ease-in-out;
        }
        .login-card h3 {
            text-align: center;
            margin-bottom: 10px;
            font-weight: bold;
            color: #333;
        }
        .login-card p {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
        }
        .form-control {
            height: 45px;
            font-size: 15px;
            border-radius: 10px;
        }
        .password-wrapper {
            position: relative;
        }
        .password-wrapper i {
            position: absolute;
            top: 12px;
            right: 15px;
            cursor: pointer;
            color: #999;
        }
        .btn-login {
            background: linear-gradient(135deg, #a777e3, #b677e3ff) !important;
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
        .btn-login:hover {
            background: linear-gradient(135deg, #5b76e5, #905ee3) !important;
            box-shadow: 0px 6px 16px rgba(91, 118, 229, 0.6);
            transform: scale(1.05);
        }
        .forgot-password {
            text-align: right;
            display: block;
            margin-top: 8px;
            color: #6e8efb;
            font-weight: 500;
            text-decoration: none;
        }
        .forgot-password:hover {
            text-decoration: underline;
        }
        .alert-custom {
            border-radius: 10px;
            padding: 10px;
            text-align: center;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<?php include('includes/header.php'); ?>

<div class="login-wrapper">
    <div class="login-card">
        <h3><i class="fa-solid fa-user-shield"></i> Admin Login</h3>
        <p>Access your admin dashboard securely</p>

        <?php if (!empty($msg)) { ?>
            <div class="alert alert-danger alert-custom" role="alert">
                <i class="fa-solid fa-circle-exclamation"></i> <?php echo htmlentities($msg); ?>
            </div>
        <?php } ?>

        <form method="post" id="loginForm" onsubmit="return validateForm()">
            <div class="mb-3">
                <label class="form-label"><i class="fa-solid fa-user"></i> Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter your username" required autocomplete="off">
            </div>

            <div class="mb-2 password-wrapper">
                <label class="form-label"><i class="fa-solid fa-lock"></i> Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required autocomplete="off">
                <i class="fa-solid fa-eye" id="togglePassword"></i>
            </div>


            <button type="submit" name="login" class="btn btn-login mt-3">
                <i class="fa-solid fa-right-to-bracket"></i> Login
            </button>
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Show/Hide Password Script -->
<script>
const togglePassword = document.querySelector("#togglePassword");
const password = document.querySelector("#password");
togglePassword.addEventListener("click", function () {
    const type = password.getAttribute("type") === "password" ? "text" : "password";
    password.setAttribute("type", type);
    this.classList.toggle("fa-eye-slash");
});

// Client-side validation
function validateForm() {
    const username = document.querySelector('input[name="username"]').value.trim();
    const passwordVal = document.querySelector('input[name="password"]').value.trim();

    if (username === "" || passwordVal === "") {
        alert("Please fill in all fields!");
        return false;
    }
    return true;
}
</script>
</body>
</html>
