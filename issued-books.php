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
    <title>Library Management System | Issued Books</title>

    <!-- BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT AWESOME -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- DATATABLES -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <!-- CUSTOM STYLES -->
    <style>
        body {
            background: #f4f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-bottom: 60px;
        }

        /* Page Title */
        .page-header {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Card Styling */
        .card {
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 6px 25px rgba(0,0,0,0.08);
            border: none;
            padding: 15px;
        }

        /* Table Header */
        table.dataTable thead th {
            background: linear-gradient(135deg, #4e54c8, #00c6ff);
            color: #fff;
            text-align: center;
            font-size: 15px;
            font-weight: 600;
            padding: 14px;
            border: none;
        }

        /* Table Body */
        table.dataTable tbody td {
            text-align: center;
            vertical-align: middle;
            padding: 12px;
            font-size: 14px;
            color: #333;
        }

        /* Hover Effect */
        table.dataTable tbody tr:hover {
            background-color: #f0f9ff;
            transition: 0.3s ease-in-out;
        }

        /* Status Badges */
        .badge-pending {
            background-color: #ff4757;
            color: #fff;
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 500;
        }

        .badge-returned {
            background-color: #2ecc71;
            color: #fff;
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 500;
        }

        /* Footer */
        footer {
            background: #2c3e50;
            color: #fff;
            padding: 12px;
            text-align: center;
            font-size: 14px;
            position: fixed;
            bottom: 0;
            width: 100%;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        }

        /* Buttons */
        .btn-back {
            background: linear-gradient(135deg, #00c6ff, #007bff);
            border: none;
            padding: 8px 18px;
            color: #fff;
            border-radius: 10px;
            transition: 0.3s;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .btn-back:hover {
            background: linear-gradient(135deg, #007bff, #00c6ff);
        }
    </style>
</head>
<body>

<!-- Header -->
<?php include('includes/header.php'); ?>

<!-- Page Content -->
<div class="container mt-4">
    <h2 class="page-header"><i class="fa fa-book-open"></i> Issued Books</h2>

    <div class="card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <button onclick="history.back()" class="btn-back"><i class="fa fa-arrow-left"></i> Back</button>
        </div>
        <div class="table-responsive">
            <table id="issuedBooks" class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Book Name</th>
                        <th>ISBN</th>
                        <th>Issued Date</th>
                        <th>Return Date</th>
                        <th>Fine (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $sid=$_SESSION['stdid'];
                    $sql="SELECT books.BookName,books.ISBNNumber,issuedbookdetails.IssuesDate,
                                 issuedbookdetails.ReturnDate,issuedbookdetails.id as rid,
                                 issuedbookdetails.fine 
                          FROM issuedbookdetails 
                          JOIN students ON students.StudentId=issuedbookdetails.StudentId 
                          JOIN books ON books.id=issuedbookdetails.BookId 
                          WHERE students.StudentId=:sid 
                          ORDER BY issuedbookdetails.id DESC";
                    $query = $dbh -> prepare($sql);
                    $query-> bindParam(':sid', $sid, PDO::PARAM_STR);
                    $query->execute();
                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                    $cnt=1;
                    if($query->rowCount() > 0) {
                        foreach($results as $result) { ?>                                      
                            <tr>
                                <td><?php echo htmlentities($cnt);?></td>
                                <td><?php echo htmlentities($result->BookName);?></td>
                                <td><?php echo htmlentities($result->ISBNNumber);?></td>
                                <td><?php echo htmlentities($result->IssuesDate);?></td>
                                <td>
                                    <?php if($result->ReturnDate=="") { ?>
                                        <span class="badge-pending">Not Returned</span>
                                    <?php } else { ?>
                                        <span class="badge-returned"><?php echo htmlentities($result->ReturnDate);?></span>
                                    <?php } ?>
                                </td>
                                <td><?php echo htmlentities($result->fine);?></td>
                            </tr>
                        <?php $cnt=$cnt+1; } 
                    } ?>    
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <?php include('includes/footer.php'); ?>
</footer>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#issuedBooks').DataTable({
            "pageLength": 5,
            "lengthMenu": [5,10,20,50],
            "language": {
                "search": "🔍 Search:"
            }
        });
    });
</script>

</body>
</html>
<?php } ?>
