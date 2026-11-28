<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0) { 
    header('location:index.php');
} else {
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>User Dashboard | Online Library Management System</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Custom Styles -->
    <style>
        body {
            background: #f5f7fa;
            font-family: 'Open Sans', sans-serif;
        }
        .header-line {
            font-size: 26px;
            font-weight: bold;
            text-align: center;
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 20px;
        }
        .card {
            border: none;
            border-radius: 15px;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
        }
        .card:hover {
            transform: scale(1.05);
            box-shadow: 0px 8px 25px rgba(0,0,0,0.2);
        }
        .card i {
            font-size: 50px;
            margin-bottom: 15px;
        }
        footer {
            background-color: #222;
            color: #bbb;
            text-align: center;
            padding: 12px;
            margin-top: 40px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <?php include('includes/header.php'); ?>

    <div class="container mt-4">
        <h2 class="header-line">User Dashboard</h2>

        <div class="row g-4">
            <!-- Books Listed -->
            <div class="col-md-4">
                <a href="listed-books.php" class="text-decoration-none">
                    <div class="card text-center p-4" style="background: linear-gradient(135deg, #28a745, #4cd964); color: #fff;">
                        <i class="fas fa-book"></i>
                        <?php 
                        $sql ="SELECT id from books ";
                        $query = $dbh -> prepare($sql);
                        $query->execute();
                        $listdbooks=$query->rowCount();
                        ?>
                        <h3><?php echo htmlentities($listdbooks);?></h3>
                        <h5>Total Books Listed</h5>
                    </div>
                </a>
            </div>

            <!-- Books Not Returned -->
            <div class="col-md-4">
                <div class="card text-center p-4" style="background: linear-gradient(135deg, #f7971e, #ffd200); color: #fff;">
                    <i class="fas fa-recycle"></i>
                    <?php 
                    $rsts=0;
                    $sid=$_SESSION['stdid'];
                    $sql2 ="SELECT id from issuedbookdetails where StudentID=:sid and (RetrunStatus=:rsts || RetrunStatus is null || RetrunStatus='')";
                    $query2 = $dbh -> prepare($sql2);
                    $query2->bindParam(':sid',$sid,PDO::PARAM_STR);
                    $query2->bindParam(':rsts',$rsts,PDO::PARAM_STR);
                    $query2->execute();
                    $returnedbooks=$query2->rowCount();
                    ?>
                    <h3><?php echo htmlentities($returnedbooks);?></h3>
                    <h5>Books Not Returned</h5>
                </div>
            </div>

            <!-- Total Issued Books -->
            <div class="col-md-4">
                <a href="issued-books.php" class="text-decoration-none">
                    <div class="card text-center p-4" style="background: linear-gradient(135deg, #0072ff, #00c6ff); color: #fff;">
                        <i class="fas fa-book-open"></i>
                        <?php 
                        $ret =$dbh -> prepare("SELECT id from issuedbookdetails where StudentID=:sid");
                        $ret->bindParam(':sid',$sid,PDO::PARAM_STR);
                        $ret->execute();
                        $totalissuedbook=$ret->rowCount();
                        ?>
                        <h3><?php echo htmlentities($totalissuedbook);?></h3>
                        <h5>Total Issued Books</h5>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <?php include('includes/footer.php'); ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php } ?>
