<?php
session_start();
include('includes/config.php');
error_reporting(0);

if(strlen($_SESSION['login'])==0) {   
    header('location:index.php');
} else { 
    if(isset($_POST['change'])) {
        $password = md5($_POST['password']);
        $newpassword = md5($_POST['newpassword']);
        $email = $_SESSION['login'];
        $sql ="SELECT Password FROM students WHERE EmailId=:email and Password=:password";
        $query = $dbh->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        
        if($query->rowCount() > 0) {
            $con = "UPDATE students SET Password=:newpassword WHERE EmailId=:email";
            $chngpwd1 = $dbh->prepare($con);
            $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
            $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
            $chngpwd1->execute();
            $msg = "Your password has been changed successfully!";
        } else {
            $error = "Your current password is incorrect!";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Change Password | Cyber Security Portal</title>
     
    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        /* Apply clean font everywhere */
        body, input, button, select, textarea {
            font-family: 'Poppins', sans-serif !important;
        }

        /* Page Background */
        body {
            background: linear-gradient(135deg, #0a0024, #160042, #1a0055);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            color: #fff;
        }

        /* Wrapper */
        .content-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 50px;
        }

        /* Glassmorphic Card */
        .card {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            padding: 30px;
            width: 450px;
            border-radius: 15px;
            animation: fadeIn 0.8s ease-in-out;
        }

        /* Title */
        .card h3 {
            text-align: center;
            font-weight: 600;
            font-size: 24px;
            margin-bottom: 25px;
            background: linear-gradient(45deg, #6a00ff, #ff00c3);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Input Fields */
        .form-control {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff !important; /* FIX: Ensure text is visible */
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 15px;
            font-weight: 500;
            font-family: 'Poppins', sans-serif !important;
        }

        /* Placeholder */
        .form-control::placeholder {
            color: #d1d1d1 !important;
            opacity: 1;
            font-size: 14px;
        }

        /* Input Focus */
        .form-control:focus {
            outline: none;
            border-color: #ff00c3;
            box-shadow: 0 0 10px #ff00c3;
            background: rgba(255, 255, 255, 0.15);
        }

        /* Button */
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(45deg, #6a00ff, #ff00c3);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            font-family: 'Poppins', sans-serif !important;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background: linear-gradient(45deg, #ff00c3, #6a00ff);
            box-shadow: 0 0 15px #ff00c3;
        }

        /* Success & Error Messages */
        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
            font-family: 'Poppins', sans-serif !important;
        }

        .alert-success {
            background: rgba(0, 255, 100, 0.2);
            color: #00ff9d;
            border: 1px solid #00ff9d;
        }

        .alert-danger {
            background: rgba(255, 0, 60, 0.2);
            color: #ff4e8b;
            border: 1px solid #ff4e8b;
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media screen and (max-width: 500px) {
            .card {
                width: 90%;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="content-wrapper">
    <div class="card">
        <h3>🔐 Change Your Password</h3>
        
        <?php if($error){ ?>
            <div class="alert alert-danger"><?php echo htmlentities($error); ?></div>
        <?php } else if($msg){ ?>
            <div class="alert alert-success"><?php echo htmlentities($msg); ?></div>
        <?php } ?>

        <form method="post" name="chngpwd" onsubmit="return valid();">
            <input class="form-control" type="password" name="password" placeholder="Current Password" required />
            <input class="form-control" type="password" name="newpassword" placeholder="New Password" required />
            <input class="form-control" type="password" name="confirmpassword" placeholder="Confirm New Password" required />
            <button type="submit" name="change" class="btn-submit">Update Password</button>
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<script>
function valid() {
    let np = document.chngpwd.newpassword.value;
    let cp = document.chngpwd.confirmpassword.value;
    if (np !== cp) {
        alert("New Password and Confirm Password do not match!");
        return false;
    }
    return true;
}
</script>

</body>
</html>
<?php } ?>
