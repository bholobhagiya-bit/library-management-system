<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Library Management System - Home</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f9f9f9;
      color: #333;
    }

    /* Navbar */
    .navbar {
      background: #fff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    .navbar-brand {
      font-weight: 700;
      font-size: 1.4rem;
      color: #28a745 !important;
    }
    .nav-link {
      font-weight: 500;
      margin-right: 15px;
      color: #333 !important;
    }
    .nav-link:hover {
      color: #28a745 !important;
    }
    .btn-register {
      background: #28a745;
      color: #fff !important;
      font-weight: 600;
      border-radius: 25px;
      padding: 8px 20px;
    }

    /* Hero Section */
    .hero {
      padding: 80px 0;
    }
    .hero h1 {
      font-size: 2.8rem;
      font-weight: 700;
    }
    .hero p {
      margin: 20px 0;
      font-size: 1.1rem;
      color: #555;
    }
    .hero img {
      max-width: 100%;
    }

    /* Clients Section */
    .clients {
      padding: 50px 0;
      text-align: center;
    }
    .clients img {
      max-height: 50px;
      margin: 20px;
      opacity: 0.7;
      transition: 0.3s;
    }
    .clients img:hover {
      opacity: 1;
    }

    /* Features Section */
    .features {
      padding: 80px 0;
    }
    .feature-card {
      text-align: center;
      padding: 30px;
      border: 1px solid #eee;
      border-radius: 12px;
      background: #fff;
      transition: all 0.3s;
    }
    .feature-card:hover {
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      transform: translateY(-5px);
    }
    .feature-card i {
      font-size: 40px;
      color: #28a745;
      margin-bottom: 15px;
    }

    /* Section alternating */
    .info-section {
      padding: 60px 0;
    }
    .info-section img {
      max-width: 100%;
      border-radius: 12px;
    }

    /* Footer */
    footer {
      background: #f1f1f1;
      padding: 20px;
      text-align: center;
      color: #555;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<?php include('includes/header.php'); ?>

<!-- Content container -->
<div id="main-content">
  <!-- Default load = Home page sections -->
  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <h1>Manage your Library <span style="color:#28a745;">Smarter</span></h1>
          <p>A modern system to manage books, members, and borrowing seamlessly with real-time reports.</p>
          <p>Manage books, users, and borrowing seamlessly with a modern dashboard.</p>
        </div>
        <div class="col-md-6 text-center">
          <img src="assets/img/library-hero.png" alt="Library Illustration">
        </div>
      </div>
    </div>
  </section>

  <!-- Clients -->
  <section class="clients">
    <div class="container">
      <h5 class="text-muted">Trusted by 500+ institutions</h5>
      <div class="d-flex justify-content-center flex-wrap">
        <img src="assets/img/client1.png" alt="client">
        <img src="assets/img/client2.png" alt="client">
        <img src="assets/img/client3.png" alt="client">
        <img src="assets/img/client4.png" alt="client">
      </div>
    </div>
  </section>

  <!-- Features -->
  <section class="features">
    <div class="container">
      <h2 class="text-center mb-5">Key Features</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="feature-card">
            <i class="fa-solid fa-book"></i>
            <h5>Books</h5>
            <p>Manage all books with categories, authors and availability.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
            <i class="fa-solid fa-user-group"></i>
            <h5>Members</h5>
            <p>Track library members, profiles, and membership status.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
            <i class="fa-solid fa-hand-holding"></i>
            <h5>Borrowing</h5>
            <p>Manage borrowing/returning of books efficiently.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Info Section 1 -->
  <section class="info-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          <img src="assets/img/library-stats.png" alt="Stats">
        </div>
        <div class="col-md-6">
          <h3>Smart Reports & Insights</h3>
          <p>Access real-time analytics on borrowing trends, member activity, and popular books.</p>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Footer -->
<?php include('includes/footer.php'); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){
    // Only intercept Home link
    $(document).on("click", "a.nav-link[href='Home.php']", function(e){
        e.preventDefault();
        $("#main-content").fadeOut(100, function(){
            $("#main-content").load("Home.php #main-content>*", function(){
                $("#main-content").fadeIn(200);
            });
        });
    });
});
</script>
</body>
</html>
