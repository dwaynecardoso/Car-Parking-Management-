<?php
session_start();


if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); // Redirect to login page if not logged in
    exit();
}

// DB connection
$servername = "localhost";
$username = "root";  
$password = "";     
$dbname = "car_parking_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//  Set timezone for both PHP and MySQL
date_default_timezone_set("Asia/Kolkata"); 
$conn->query("SET time_zone = '+05:30'");


//  Step 1: Handle Exit Request (before entry form logic)
if (isset($_POST['exit_car_id'])) {
    $car_id = $_POST['exit_car_id'];

    // 1) Fetch slot_number and entry_time of that car
    $result = $conn->query("SELECT slot_number, entry_time FROM parking_records WHERE id = $car_id");
    if ($result && $row = $result->fetch_assoc()) {
        $slot_number = $row['slot_number'];
        $entry_time  = $row['entry_time'];

        // 2) Calculate duration & charges (10 per hour)
        $exit_time = date("Y-m-d H:i:s");
        $hours = ceil((strtotime($exit_time) - strtotime($entry_time)) / 3600);
        // Make sure it's at least 1 hour
if ($hours < 1) {
    $hours = 1;
}
        $charge = $hours * 10;

        // 3) Update parking_records with exit_time & charge
       $conn->query("UPDATE parking_records 
              SET exit_time = '$exit_time', amount = $charge, payment_status = 'PAID' 
              WHERE id = $car_id");


        // 4) Free the slot
       $conn->query("UPDATE slots SET is_occupied = 0 WHERE slot_number = '$slot_number'");


        $_SESSION['success'] = "Car exited successfully. Duration: $hours hrs, Charge: ₹$charge";
    } else {
        $_SESSION['error'] = "Car not found!";
    }

    header("Location: form.php");
    exit();
}

//  Step 2: Fetch available slots
$slots_result = $conn->query("
    SELECT slot_number
    FROM slots
    WHERE is_occupied = 0
    ORDER BY LEFT(slot_number, 1),
             CAST(SUBSTRING(slot_number, 2) AS UNSIGNED)
");



//  Step 3: Fetch currently parked cars (no exit yet)
$active_cars = $conn->query("
    SELECT pr.id, pr.username, pr.car_number, pr.car_model, pr.slot_number, pr.entry_time
    FROM parking_records pr
    WHERE pr.exit_time IS NULL
    ORDER BY pr.entry_time
");

//  Step 4: Handle New Entry Form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'])) {
    $username    = $_POST['username'];
    $car_number  = $_POST['car_number'];
    $car_model   = $_POST['car_model'];
    $slot_number = $_POST['slot_number'];

    // Insert new record
    $sql = "INSERT INTO parking_records (username, car_number, car_model, slot_number) 
            VALUES ('$username', '$car_number', '$car_model', '$slot_number')";

    if ($conn->query($sql) === TRUE) {
        // Mark slot as occupied
        $conn->query("UPDATE slots SET is_occupied = 1 WHERE slot_number = '$slot_number'");

        $_SESSION['success'] = "Car added successfully and slot reserved!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }

    header("Location: form.php");
    exit();
}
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
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a href="#" class="navbar-brand">CAR PARKING MANAGEMENT</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navmenu" >
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="revenue.php" class="nav-link">revenue</a></li>
                    <li class="nav-item"><a href="manage_admin.php" class="nav-link">manage admin</a></li>
                    <li class="nav-item"><a href="download_excel.php" class="nav-link">download excel</a></li>
                    <li class="nav-item"><a href="admin_logout.php" class="nav-link">admin logout</a></li>
                    
                </ul>
            </div>
        </div>
    </nav>

<!-- 🚗 Car Entry Form Section -->
<section class="py-5">
  <div class="container">

<?php if (isset($_SESSION['success'])): ?>
  <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
  <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
  <?php unset($_SESSION['error']); ?>
<?php endif; ?>

    <h3 class="mb-4">ADD CAR ENTRY</h3>
    <form action="form.php" method="POST">
      <!-- User Name -->
      <div class="mb-3">
        <label for="username" class="form-label">User Name</label>
        <input type="text" class="form-control" id="username" name="username" required>
      </div>
      <!-- Car Number -->
      <div class="mb-3">
        <label for="car_number" class="form-label">Car Number</label>
        <input type="text" class="form-control" id="car_number" name="car_number" required>
      </div>
      <!-- Car Model -->
      <div class="mb-3">
        <label for="car_model" class="form-label">Car Model</label>
        <input type="text" class="form-control" id="car_model" name="car_model">
      </div>
      <!-- Slot Number -->
      <div class="mb-3">
        <label for="slot_number" class="form-label">Slot Number</label>
        <select class="form-select" id="slot_number" name="slot_number" required>
          <option value="">Select Slot</option>
          <?php if ($slots_result && $slots_result->num_rows > 0): ?>
              <?php while ($slot = $slots_result->fetch_assoc()): ?>
                  <option value="<?= $slot['slot_number'] ?>">Slot <?= $slot['slot_number'] ?></option>
              <?php endwhile; ?>
          <?php else: ?>
              <option value="" disabled>No slots available</option>
          <?php endif; ?>
        </select>
      </div>
      <!-- Submit -->
      <button type="submit" class="btn btn-primary">Add Entry</button>
    </form>
  </div>
</section>

<!-- 🚗 Exit Car Section -->
<section class="py-5 bg-light">
  <div class="container">
    <h3 class="mb-4">EXIT CARS</h3>

    <?php if ($active_cars && $active_cars->num_rows > 0): ?>
      <table class="table table-bordered ">
        <thead>
          <tr>
            <th>User</th>
            <th>Car Number</th>
            <th>Car Model</th>
            <th>Slot</th>
            <th>Entry Time</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($car = $active_cars->fetch_assoc()): ?>
            <tr>
              <td><?= $car['username'] ?></td>
              <td><?= $car['car_number'] ?></td>
              <td><?= $car['car_model'] ?></td>
              <td><?= $car['slot_number'] ?></td>
              <td><?= $car['entry_time'] ?></td>
              <td>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="exit_car_id" value="<?= $car['id'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">Exit</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No cars are currently parked.</p>
    <?php endif; ?>
  </div>
</section>

<?php $conn->close(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
