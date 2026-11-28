<?php 
session_start();
include('includes/config.php');
error_reporting(0);

if(isset($_POST['signup']))
{
    // Generate Student ID
    $count_my_page = ("studentid.txt");
    $hits = file($count_my_page);
    $hits[0]++;
    $fp = fopen($count_my_page , "w");
    fputs($fp , "$hits[0]");
    fclose($fp); 
    $StudentId = $hits[0];   

    $fname = $_POST['fullanme'];
    $mobileno = $_POST['mobileno'];
    $email = $_POST['email']; 
    $password = md5($_POST['password']); 
    $status = 1;

    $sql = "INSERT INTO students(StudentId, FullName, MobileNumber, EmailId, Password, Status) 
            VALUES(:StudentId, :fname, :mobileno, :email, :password, :status)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':StudentId', $StudentId, PDO::PARAM_STR);
    $query->bindParam(':fname', $fname, PDO::PARAM_STR);
    $query->bindParam(':mobileno', $mobileno, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':password', $password, PDO::PARAM_STR);
    $query->bindParam(':status', $status, PDO::PARAM_STR);
    $query->execute();
    $lastInsertId = $dbh->lastInsertId();

    if($lastInsertId){
        echo "<script>alert('Registration successful! Your Student ID is $StudentId');</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Student Signup | Online Library</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FONT AWESOME -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- CUSTOM STYLES -->
    <style>
        body {
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            font-family: 'Poppins', sans-serif;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.25);
        }
        .card-header {
            background: #4f46e5;
            color: #fff;
            text-align: center;
            padding: 15px;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            font-size: 20px;
            font-weight: bold;
        }
        .form-control {
            height: 45px;
            border-radius: 10px;
        }
        .btn-primary {
            background-color: #4f46e5;
            border: none;
            border-radius: 10px;
            padding: 10px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background-color: #06b6d4;
        }
        #user-availability-status {
            font-weight: bold;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script>
    function valid(){
        if(document.signup.password.value != document.signup.confirmpassword.value){
            alert("Password and Confirm Password do not match!");
            document.signup.confirmpassword.focus();
            return false;
        }
        return true;
    }

    function checkAvailability(){
        $("#loaderIcon").show();
        jQuery.ajax({
            url: "check_availability.php",
            data: 'emailid=' + $("#emailid").val(),
            type: "POST",
            success:function(data){
                $("#user-availability-status").html(data);
                $("#loaderIcon").hide();
            },
            error:function(){}
        });
    }
    </script>
</head>
<body>
    <?php include('includes/header.php'); ?>

    <div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header">
                    <i class="fa fa-user-plus"></i> Student Signup
                </div>
                <div class="card-body p-4">
                    <form name="signup" method="post" onSubmit="return valid();">
                        
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input class="form-control" type="text" name="fullanme" autocomplete="off" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mobile Number</label>
                            <input class="form-control" type="text" name="mobileno" maxlength="10" autocomplete="off" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input class="form-control" type="email" name="email" id="emailid" onBlur="checkAvailability()" autocomplete="off" required>
                            <span id="user-availability-status" class="small"></span>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input class="form-control" type="password" name="password" autocomplete="off" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input class="form-control" type="password" name="confirmpassword" autocomplete="off" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="signup" class="btn btn-primary" id="submit">
                                <i class="fa fa-user-plus"></i> Register Now
                            </button>
                        </div>
                    </form>
                </div>
                <div class="text-center mb-3">
                    <p class="mb-0">Already have an account? <a href="index.php" class="text-primary">Login here</a></p>
                </div>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php'); ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
