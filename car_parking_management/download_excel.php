<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "car_parking_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// If user clicked a download button (type is set)
if (isset($_GET['type'])) {

    $type = $_GET['type']; // parking or admin_logs
    $filter = $_GET['filter'] ?? 'all'; // all, today, month, year

    //  PARKING RECORDS EXPORT
    if ($type === "parking") {
        $filename = "parking_records_{$filter}.xls";
        $query = "
            SELECT 
                id, 
                username, 
                car_number, 
                car_model, 
                slot_number, 
                DATE_FORMAT(entry_time, '%Y-%m-%d %H:%i:%s') AS entry_time,
                DATE_FORMAT(exit_time, '%Y-%m-%d %H:%i:%s') AS exit_time,
                payment_status, 
                amount 
            FROM parking_records 
            WHERE 1
        ";

        // Apply filters
        if ($filter === 'today') {
            $query .= " AND DATE(entry_time) = CURDATE()";
        } elseif ($filter === 'month') {
            $query .= " AND MONTH(entry_time) = MONTH(CURDATE()) AND YEAR(entry_time) = YEAR(CURDATE())";
        } elseif ($filter === 'year') {
            $query .= " AND YEAR(entry_time) = YEAR(CURDATE())";
        }

        $headers = ["ID", "Username", "Car Number", "Car Model", "Slot Number", "Entry Time", "Exit Time", "Payment Status", "Amount"];
    }

    //  ADMIN LOGS EXPORT
    elseif ($type === "admin_logs") {
        $filename = "admin_logs_{$filter}.xls";
        $query = "
            SELECT 
                id, 
                username, 
                DATE_FORMAT(entry_time, '%Y-%m-%d %H:%i:%s') AS entry_time,
                DATE_FORMAT(exit_time, '%Y-%m-%d %H:%i:%s') AS exit_time
            FROM admin_logs 
            WHERE 1
        ";

        if ($filter === 'today') {
            $query .= " AND DATE(entry_time) = CURDATE()";
        } elseif ($filter === 'month') {
            $query .= " AND MONTH(entry_time) = MONTH(CURDATE()) AND YEAR(entry_time) = YEAR(CURDATE())";
        } elseif ($filter === 'year') {
            $query .= " AND YEAR(entry_time) = YEAR(CURDATE())";
        }

        $headers = ["Log ID", "Admin Username", "Login Time", "Logout Time"];
    }

    // Invalid type
    else {
        die("Invalid type specified!");
    }

    // Run query and export
    $result = $conn->query($query);

    // ✅ Send headers first
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=$filename");
    header("Pragma: no-cache");
    header("Expires: 0");

    // ✅ Then send Excel-safe inline CSS
    echo "<style>
            td { mso-number-format:'@'; white-space:nowrap; }
            th { background-color:#f2f2f2; text-align:center; }
          </style>";

    echo "<table border='1'>";
    echo "<tr>";
    foreach ($headers as $header) {
        echo "<th>$header</th>";
    }
    echo "</tr>";

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            foreach ($row as $key => $value) {
                if (is_null($value)) $value = '';
                
                if (in_array($key, ['entry_time', 'exit_time', 'car_number'])) {
                    //  Prevent Excel from converting scientific notation 
                    if (preg_match('/e\+?\d+$/i', $value)) {
                        $value = "&#8203;" . $value; // add invisible zero-width space
                    }
                    echo "<td style='mso-number-format:\"@\";'>$value</td>";
                } else {
                    echo "<td>$value</td>";
                }
            }
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='" . count($headers) . "'>No data available</td></tr>";
    }
    echo "</table>";

    $conn->close();
    exit(); // stop HTML below from running
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<title>Download Excel</title>
</head>
<body>

<!-- ✅ Navbar -->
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
                <li class="nav-item"><a href="admin_logout.php" class="nav-link">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- ✅ Main Content -->
<div class="container py-5 text-center">
    <h2 class="mb-4">📊 Download Excel Reports</h2>

    <div class="row justify-content-center">
        <!-- Parking Records Section -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm p-4">
                <div class="card-body">
                    <h4>Parking Records</h4>
                    <div class="mt-3">
                        <a href="?type=parking&filter=all" class="btn btn-success btn-lg m-1">All</a>
                        <a href="?type=parking&filter=today" class="btn btn-primary btn-lg m-1">Today</a>
                        <a href="?type=parking&filter=month" class="btn btn-warning btn-lg m-1">This Month</a>
                        <a href="?type=parking&filter=year" class="btn btn-danger btn-lg m-1">This Year</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Logs Section -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm p-4">
                <div class="card-body">
                    <h4>Admin Logs</h4>
                    <div class="mt-3">
                        <a href="?type=admin_logs&filter=all" class="btn btn-success btn-lg m-1">All</a>
                        <a href="?type=admin_logs&filter=today" class="btn btn-primary btn-lg m-1">Today</a>
                        <a href="?type=admin_logs&filter=month" class="btn btn-warning  btn-lg m-1">This Month</a>
                        <a href="?type=admin_logs&filter=year" class="btn btn-danger  btn-lg m-1">This Year</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
