<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0) {   
    header('location:index.php');
} else { 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title>Online Library Management System | Request Books</title>
    
    <!-- Bootstrap 5 & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        /* Global Styling */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        /* Header / Navbar Styling */
        .navbar {
            background: linear-gradient(90deg, #1e3c72, #2a5298);
            padding: 12px 25px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }
        .navbar-brand {
            font-size: 22px;
            font-weight: bold;
            color: #fff !important;
        }
        .nav-link {
            color: #fff !important;
            margin-left: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: #ffeb3b !important;
        }
        .logout-btn {
            border-radius: 25px;
            padding: 6px 18px;
            font-weight: 600;
        }

        /* Page Title */
        .header-line {
            font-weight: 700;
            color: #2a5298;
            margin-bottom: 25px;
            text-transform: uppercase;
        }

        /* Book Cards */
        .book-card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            background: #fff;
            margin-bottom: 25px;
            transition: all 0.3s ease-in-out;
            border: none;
        }
        .book-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
        }
        .book-image {
            height: 220px;
            object-fit: cover;
            width: 100%;
        }
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
        }
        .card-text {
            font-size: 14px;
            color: #555;
        }
        .badge-qty {
            font-size: 14px;
            padding: 6px 10px;
            border-radius: 8px;
        }

        /* Buttons */
        .btn-custom {
            border-radius: 25px;
            padding: 6px 16px;
            font-weight: 500;
            font-size: 14px;
            transition: 0.3s;
        }
        .btn-request { background-color: #28a745; color: #fff; }
        .btn-request:hover { background-color: #218838; }

        .btn-return { background-color: #ffc107; color: #000; }
        .btn-return:hover { background-color: #e0a800; }

        .btn-details { background-color: #007bff; color: #fff; }
        .btn-details:hover { background-color: #0056b3; }
    </style>
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
            <i class="fa fa-book-open-reader me-2"></i> Library Management System
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fa fa-home me-1"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="issued-books.php"><i class="fa fa-book me-1"></i> Issued Books</a></li>
                <li class="nav-item"><a class="nav-link" href="account.php"><i class="fa fa-user-circle me-1"></i> Account</a></li>
                <li class="nav-item">
                    <a class="btn btn-danger logout-btn ms-3" href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Content -->
<div class="content-wrapper py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h3 class="header-line">📚 Request & Return Books</h3>
            </div>
        </div>

        <div class="row">
<?php 
$sql = "SELECT 
            books.id as bookid,
            books.BookName,
            books.bookQty,
            books.bookImage,
            books.ISBNNumber,
            authors.AuthorName,
            category.CategoryName,
            (SELECT COUNT(*) FROM issuedbookdetails ib WHERE ib.BookId = books.id AND ib.RetrunStatus IS NULL) AS notReturned
        FROM books
        LEFT JOIN authors ON authors.id = books.AuthorId
        LEFT JOIN category ON category.id = books.CatId
        GROUP BY books.id";

$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);

if($query->rowCount() > 0) {
    foreach($results as $result) { 
        $availableQty = $result->bookQty - $result->notReturned;
?>  

<div class="col-md-4">
    <div class="card book-card">
        <img src="admin/bookimg/<?php echo htmlentities($result->bookImage);?>" class="book-image" alt="Book">
        <div class="card-body p-3">
            <h5 class="card-title"><?php echo htmlentities($result->BookName);?></h5>
            <p class="card-text">
                <strong>Author:</strong> <?php echo htmlentities($result->AuthorName);?><br>
                <strong>ISBN:</strong> <?php echo htmlentities($result->ISBNNumber);?><br>
                <strong>Total Qty:</strong> <?php echo htmlentities($result->bookQty);?><br>
                <span class="badge bg-success badge-qty">Available: <?php echo htmlentities($availableQty);?></span>
            </p>
            </div>
    </div>
</div>

<?php 
    } 
} 
?>  
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php } ?>
