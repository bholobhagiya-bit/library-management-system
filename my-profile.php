<?php
session_start();
include('includes/config.php');
error_reporting(0);

if(strlen($_SESSION['login'])==0){   
    header('location:index.php');
} else { 

if(isset($_POST['update'])) {
    $sid = $_SESSION['stdid'];  
    $fname = $_POST['fullanme'];
    $mobileno = $_POST['mobileno'];

    $sql="UPDATE students SET FullName=:fname, MobileNumber=:mobileno, UpdationDate=NOW() WHERE StudentId=:sid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':sid',$sid,PDO::PARAM_STR);
    $query->bindParam(':fname',$fname,PDO::PARAM_STR);
    $query->bindParam(':mobileno',$mobileno,PDO::PARAM_STR);
    $query->execute();

    echo "<script>alert('✅ Your profile has been updated successfully!');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>My Profile | Online Library Management System</title>
    
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f8f9fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .profile-card {
            background: #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 12px;
            padding: 25px;
            transition: all 0.3s ease;
        }
        .profile-card:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 25px rgba(0,0,0,0.2);
        }
        .header-title {
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
        }
        .status-active {
            color: green;
            font-weight: bold;
        }
        .status-blocked {
            color: red;
            font-weight: bold;
        }
        .btn-custom {
    background-color: #007bff !important; /* Force blue color */
    color: #fff !important; /* Force white text */
    font-weight: bold;
    padding: 10px 18px;
    border-radius: 8px;
    border: none;
    transition: all 0.3s ease-in-out;
    box-shadow: 0px 4px 8px rgba(0, 123, 255, 0.3);
}
.btn-custom:hover {
    background-color: #0056b3 !important; /* Darker blue */
    box-shadow: 0px 6px 12px rgba(0, 86, 179, 0.5);
    transform: scale(1.05);
}

    </style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="container mt-4">
    <h3 class="text-center mb-4 header-title"><i class="fa-solid fa-user"></i> My Profile</h3>
    
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="profile-card">
                <form method="post" name="signup">
                    <?php 
                    $sid=$_SESSION['stdid'];
                    $sql="SELECT StudentId,FullName,EmailId,MobileNumber,RegDate,UpdationDate,Status 
                          FROM students 
                          WHERE StudentId=:sid";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':sid', $sid, PDO::PARAM_STR);
                    $query->execute();
                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                    if($query->rowCount() > 0) {
                        foreach($results as $result) { 
                    ?>  

                    <!-- Student Info -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Student ID:</label>
                        <div class="form-control bg-light"><?php echo htmlentities($result->StudentId);?></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Registered On:</label>
                        <div class="form-control bg-light"><?php echo htmlentities($result->RegDate);?></div>
                    </div>

                    <?php if($result->UpdationDate!="") { ?>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Last Updated:</label>
                        <div class="form-control bg-light"><?php echo htmlentities($result->UpdationDate);?></div>
                    </div>
                    <?php } ?>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Profile Status:</label>
                        <div class="form-control bg-light">
                            <?php if($result->Status==1){ ?>
                                <span class="status-active">Active</span>
                            <?php } else { ?>
                                <span class="status-blocked">Blocked</span>
                            <?php } ?>
                        </div>
                    </div>

                    <!-- Editable Fields -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Full Name</label>
                        <input type="text" class="form-control" name="fullanme" value="<?php echo htmlentities($result->FullName);?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Mobile Number</label>
                        <input type="text" class="form-control" name="mobileno" maxlength="10" value="<?php echo htmlentities($result->MobileNumber);?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Email</label>
                        <input type="email" class="form-control bg-light" name="email" value="<?php echo htmlentities($result->EmailId);?>" readonly>
                    </div>

                    <?php }} ?>

                   <div class="text-center">
                    <button type="submit" name="update" class="btn btn-custom">
                        <i class="fa-solid fa-save"></i> Update Profile
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<!-- JS Files -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php } ?>
