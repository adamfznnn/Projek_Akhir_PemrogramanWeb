<?php 
session_start(); 

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login_proses.php");
    exit(); 
}

include 'koneksi.php';

$nama = '';
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitasi input pengguna
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    
    // Query untuk mencari pendonor berdasarkan nama
    $query = "SELECT * FROM pendonor WHERE nama LIKE '%$nama%'";
    $result = mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #1a1a2e;
        color: #fff;
        font-family: Arial, sans-serif;
    }

    .container {
        margin-top: 50px;
        padding: 30px;
        background-color: #16213e;
        border-radius: 15px;
        box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.5);
    }

    h2 {
        color: #e94560;
        font-weight: bold;
    }

    .btn-lg {
        font-size: 1.2em;
        font-weight: bold;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }

    .btn-danger:hover {
        background-color: #c0392b;
    }

    .row {
        margin-top: 30px;
    }

    footer {
        margin-top: 50px;
        text-align: center;
        font-size: 0.9em;
        color: #888;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="text-center">Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    </div>

    <!-- Tombol Navigasi -->
    <div class="row justify-content-center mt-5">
        <div class="col-md-4 text-center">
            <a href="pendonor.php" class="btn btn-success btn-lg w-100 mb-3">Jadi Pendonor</a>
        </div>
        <div class="col-md-4 text-center">
            <a href="cari.php" class="btn btn-primary btn-lg w-100 mb-3">Cari Pendonor</a>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
    </div>

    <footer>
        <p>&copy; 2024 Donor Darah. Semua Hak Dilindungi.</p>
    </footer>
</body>

</html>