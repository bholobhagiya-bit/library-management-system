<?php
session_start();
error_reporting(0);
include('includes/config.php');

// ✅ If user is not logged in, redirect to login page
if(strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit;
}

$msg = "";
$error = "";
$sid = $_SESSION['stdid']; // Student ID from session

// ✅ If user clicks return
if(isset($_GET['return'])) {
    $rid = intval($_GET['return']);

    // ✅ Verify the book belongs to the logged-in student & status is Approved
    $sql = "SELECT BookId, Status FROM bookrequests WHERE id=:rid AND UserId=:sid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':rid', $rid, PDO::PARAM_INT);
    $query->bindParam(':sid', $sid, PDO::PARAM_STR);
    $query->execute();
    $bookData = $query->fetch(PDO::FETCH_OBJ);

    if($bookData) {
        if($bookData->Status === "Returned") {
            $error = "⚠ You have already returned this book!";
        } elseif($bookData->Status === "Pending") {
            $error = "⚠ You cannot return a book that is not yet approved!";
        } else {
            $bookId = $bookData->BookId;

            // ✅ Update book request status to Returned
            $sql2 = "UPDATE bookrequests SET Status='Returned' WHERE id=:rid";
            $query2 = $dbh->prepare($sql2);
            $query2->bindParam(':rid', $rid, PDO::PARAM_INT);
            $query2->execute();

            // ✅ Increase stock back in books table
            $sql3 = "UPDATE books SET Quantity = Quantity + 1 WHERE id=:bookId";
            $query3 = $dbh->prepare($sql3);
            $query3->bindParam(':bookId', $bookId, PDO::PARAM_INT);
            $query3->execute();

            $msg = "✅ Book returned successfully!";
        }
    } else {
        $error = "❌ Invalid request or unauthorized action.";
    }
}

// ✅ Fetch student's issued books
$sql = "SELECT br.id AS rid, br.Status, br.RequestDate, b.BookName
        FROM bookrequests br
        JOIN books b ON b.id = br.BookId
        WHERE br.UserId=:sid
        ORDER BY br.RequestDate DESC";
$query = $dbh->prepare($sql);
$query->bindParam(':sid', $sid, PDO::PARAM_STR);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Book | User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .container {
            margin-top: 40px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card p-4">
        <h3 class="text-center mb-3">📚 My Issued Books</h3>

        <!-- ✅ Display Messages -->
        <?php if($msg) { ?>
            <div class="alert alert-success text-center"><?php echo htmlentities($msg); ?></div>
        <?php } elseif($error) { ?>
            <div class="alert alert-danger text-center"><?php echo htmlentities($error); ?></div>
        <?php } ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Book Title</th>
                        <th>Request Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                if($query->rowCount() > 0) {
                    $cnt = 1;
                    foreach($results as $result) {
                ?>
                    <tr>
                        <td><?php echo htmlentities($cnt); ?></td>
                        <td><?php echo htmlentities($result->BookName); ?></td>
                        <td><?php echo htmlentities($result->RequestDate); ?></td>
                        <td>
                            <?php if($result->Status == 'Pending') { ?>
                                <span class="badge bg-warning">Pending</span>
                            <?php } elseif($result->Status == 'Approved') { ?>
                                <span class="badge bg-success">Approved</span>
                            <?php } elseif($result->Status == 'Returned') { ?>
                                <span class="badge bg-primary">Returned</span>
                            <?php } else { ?>
                                <span class="badge bg-danger">Declined</span>
                            <?php } ?>
                        </td>
                        <td>
                            <?php if($result->Status == 'Approved') { ?>
                                <a href="return-book.php?return=<?php echo $result->rid; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to return this book?');">
                                   Return
                                </a>
                            <?php } else { ?>
                                <button class="btn btn-secondary btn-sm" disabled>No Action</button>
                            <?php } ?>
                        </td>
                    </tr>
                <?php $cnt++; } } else { ?>
                    <tr>
                        <td colspan="5" class="text-center">No books issued</td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <a href="dashboard.php" class="btn btn-primary mt-3">⬅ Back to Dashboard</a>
    </div>
</div>

</body>
</html>
