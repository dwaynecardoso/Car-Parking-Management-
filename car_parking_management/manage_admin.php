<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php"); // Redirect to login page if not logged in
    exit();
}



$conn = new mysqli("localhost", "root", "", "car_parking_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

//  Handle admin add form (POST → Redirect → GET)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['username'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO admins (username, password) VALUES ('$username', '$password')";
    if ($conn->query($sql)) {
        $_SESSION['success'] = "New admin added successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }
    // Redirect to the same page to prevent resubmission
    header("Location: manage_admin.php");
    exit();
}

//  Fetch all admins
$result = $conn->query("SELECT * FROM admins");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <title>CAR PARKING MANAGEMENT</title>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark ">
    <div class="container">
        <a href="#" class="navbar-brand">CAR PARKING MANAGEMENT</a>
        <div class="collapse navbar-collapse" id="navmenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="form.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="revenue.php" class="nav-link">Revenue</a></li>
                <li class="nav-item"><a href="download_excel.php" class="nav-link">download excel</a></li>
                <li class="nav-item"><a href="admin_logout.php" class="nav-link">Admin Logout</a></li>
                
            </ul>
        </div>
    </div>
</nav>

<!-- Admin Entry Form -->
<section class="p-5">
    <div class="container">
        <h3 class="mb-4">Add New Admin</h3>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="manage_admin.php" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Admin Name</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary">Add Admin</button>
        </form>
    </div>
</section>

<!-- Admins List -->
<section class="p-5">
    <div class="container">
        <h3 class="mb-4">All Admins</h3>
        <table class="table table-bordered table-striped">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password</th>
              
            </tr>
            <?php if ($result && $result->num_rows > 0) { ?>
                <?php while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['id']; ?></td>
                        <td><?= $row['username']; ?></td>
                         <td><?= $row['password']; ?></td>
                        
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="4" class="text-center">No admins found.</td>
                </tr>
            <?php } ?>
        </table>
    </div>
</section>

<?php
if ($result) $result->free();
$conn->close();
?>
</body>
</html>
