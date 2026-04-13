  <!--php-->
<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); // Redirect to login page if not logged in
    exit();
}

// Connect to DB
$conn = new mysqli("localhost", "root", "", "car_parking_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);



// Revenue today
$today_result = $conn->query("
    SELECT SUM(amount) as total_today 
    FROM parking_records 
    WHERE payment_status='PAID' 
      AND DATE(exit_time) = CURDATE()
");
$today = $today_result->fetch_assoc()['total_today'] ?? 0;

// Revenue this month
$month_result = $conn->query("
    SELECT SUM(amount) as total_month 
    FROM parking_records 
    WHERE payment_status='PAID' 
      AND MONTH(exit_time) = MONTH(CURDATE()) 
      AND YEAR(exit_time) = YEAR(CURDATE())
");
$month = $month_result->fetch_assoc()['total_month'] ?? 0;

// Revenue this year
$year_result = $conn->query("
    SELECT SUM(amount) as total_year 
    FROM parking_records 
    WHERE payment_status='PAID' 
      AND YEAR(exit_time) = YEAR(CURDATE())
");
$year = $year_result->fetch_assoc()['total_year'] ?? 0;

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="style.css" >
    <title>CAR PARKING MANAGEMENT</title>
</head>
<body>



    <!--navbar-->
    <nav class=" navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a href="#" class="navbar-brand">CAR PARKING MANAGEMENT</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
                <span class="navbar-toggler-icon"></span>
            </button>
             <div class="collapse navbar-collapse" id="navmenu" >
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="form.php" class="nav-link">home</a></li>
                    <li class="nav-item"><a href="manage_admin.php" class="nav-link">manage admin</a></li>
                    <li class="nav-item"><a href="download_excel.php" class="nav-link">download excel</a></li>
                    <li class="nav-item"><a href="admin_logout.php" class="nav-link">admin logout</a></li>
                     
                </ul>
            </div>
        </div>


    </nav>


    <!-- Revenue Stats Section -->

<section class="revenue-section">
    <div class="container text-center">

        <h3 class="revenue-title">REVENUE SECTION</h3>

        <div class="row text-center justify-content-center">

            <!-- Today Card -->
            <div class="col-md-5 col-lg-3 mb-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title fs-1.8">TODAY</h5>

                        <p class="card-text">₹<?= number_format($today) ?></p>
                    </div>
                </div>
            </div>

            <!-- This Month Card -->
            <div class="col-md-5 col-lg-3 mb-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                     <h5 class="card-title fs-1.8 ">THIS MONTH</h5>

                        <p class="card-text">₹<?= number_format($month) ?></p>
                    </div>
                </div>
            </div>

            <!-- This Year Card -->
            <div class="col-md-5 col-lg-3 mb-3">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <h5 class="card-title fs-1.8">THIS YEAR</h5>

                        <p class="card-text">₹<?= number_format($year) ?></p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>










   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script> 
</body>
</html>