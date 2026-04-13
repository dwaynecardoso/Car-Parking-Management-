<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        $conn = new mysqli("localhost", "root", "", "car_parking_db");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $username = $_SESSION['admin_username'];
        $sql_logs = "UPDATE admin_logs 
                     SET exit_time = NOW() 
                     WHERE username = '$username' 
                     AND exit_time IS NULL 
                     ORDER BY id DESC 
                     LIMIT 1";
        $conn->query($sql_logs);
        $conn->close();
        session_unset();
        session_destroy();
    }

    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css"> <!-- ✅ Use your main stylesheet -->
<title>Admin Logout</title>

<style>
/* ✅ Page-specific only — not already in style.css */

/* Full page height */
body.logout-page {
  background-color: #f8f9fa;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

/* Center the logout section vertically and horizontally */
.logout-container {
  flex-grow: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
}

/* Red logout button */
.logout-btn {
  font-size: 1.5rem;
  padding: 15px 40px;
  background-color: #dc3545;
  color: white;
  border: none;
  border-radius: 8px;
}

/* No hover color change */
.logout-btn:hover {
  background-color: #dc3545;
  color: white;
}
</style>
</head>

<body class="logout-page">

<!-- ✅ Navbar (styled via style.css) -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a href="#" class="navbar-brand">CAR PARKING MANAGEMENT</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="form.php" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="revenue.php" class="nav-link">Revenue</a></li>
        <li class="nav-item"><a href="manage_admin.php" class="nav-link">Manage Admin</a></li>
        <li class="nav-item"><a href="download_excel.php" class="nav-link">Download Excel</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ✅ Centered Logout Section -->
<div class="logout-container">
  <h2 class="mb-4">Click below to log out</h2>
  <form method="POST">
    <button type="submit" class="logout-btn">Logout</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
