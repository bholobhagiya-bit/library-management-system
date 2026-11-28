<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (isset($_POST['change'])) {
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $newpassword = md5($_POST['newpassword']);

    $sql = "SELECT EmailId FROM students WHERE EmailId=:email AND MobileNumber=:mobile";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {
        $con = "UPDATE students SET Password=:newpassword WHERE EmailId=:email AND MobileNumber=:mobile";
        $chngpwd1 = $dbh->prepare($con);
        $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
        $chngpwd1->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
        $chngpwd1->execute();
        $successMsg = "✅ Your password has been successfully changed.";
    } else {
        $errorMsg = "❌ Invalid Email ID or Mobile Number.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Password Recovery | Library System</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- CUSTOM STYLES -->
    <style>
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .password-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
        }

        .password-container h3 {
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
            color: #333;
        }

        .form-label {
            font-weight: 600;
            color: #444;
        }

        .btn-primary {
            width: 100%;
            padding: 10px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-secondary {
            width: 100%;
            padding: 10px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            margin-top: 10px;
            transition: 0.3s;
        }

        .alert {
            font-size: 16px;
            text-align: center;
        }
    </style>

    <script type="text/javascript">
        function valid() {
            if (document.chngpwd.newpassword.value !== document.chngpwd.confirmpassword.value) {
                alert("New Password and Confirm Password do not match!");
                document.chngpwd.confirmpassword.focus();
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="container">
    <div class="password-container">
        <h3><i class="fa-solid fa-unlock-keyhole"></i> Reset Your Password</h3>
        <p class="text-center text-muted">Enter your registered Email & Mobile Number to create a new password.</p>

        <!-- Success & Error Alerts -->
        <?php if (isset($successMsg)) { ?>
            <div class="alert alert-success"><?php echo htmlentities($successMsg); ?></div>
        <?php } else if (isset($errorMsg)) { ?>
            <div class="alert alert-danger"><?php echo htmlentities($errorMsg); ?></div>
        <?php } ?>

        <!-- Password Recovery Form -->
        <form name="chngpwd" method="post" onSubmit="return valid();">
            <div class="mb-3">
                <label class="form-label">📧 Enter Registered Email ID</label>
                <input class="form-control" type="email" name="email" required autocomplete="off">
            </div>

            <div class="mb-3">
                <label class="form-label">📱 Enter Registered Mobile Number</label>
                <input class="form-control" type="text" name="mobile" pattern="[0-9]{10}" maxlength="10" required autocomplete="off">
            </div>

            <div class="mb-3">
                <label class="form-label">🔑 New Password</label>
                <input class="form-control" type="password" name="newpassword" required autocomplete="off">
            </div>

            <div class="mb-3">
                <label class="form-label">🔄 Confirm Password</label>
                <input class="form-control" type="password" name="confirmpassword" required autocomplete="off">
            </div>

            <button type="submit" name="change" class="btn btn-primary">
                <i class="fa-solid fa-key"></i> Reset Password
            </button>
            <a href="index.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Back to Login
            </a>
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<!-- BOOTSTRAP JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
