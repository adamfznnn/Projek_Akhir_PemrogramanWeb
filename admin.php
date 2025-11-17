<?php
session_start();
include 'koneksi.php';

// Cek apakah user yang login adalah admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login_proses.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #1a1a2e;
        color: #fff;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }

    .container {
        margin-top: 50px;
        padding: 20px;
        background-color: #16213e;
        border-radius: 10px;
        box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.3);
    }

    h2 {
        color: #e94560;
        text-align: center;
        margin-bottom: 30px;
    }

    .table {
        background-color: #0f3460;
        border-radius: 10px;
        overflow: hidden;
    }

    .table thead th {
        background-color: #e94560;
        color: #fff;
        text-align: center;
    }

    .table tbody tr:hover {
        background-color: #1a1a2e;
    }

    .btn {
        font-weight: bold;
        border: none;
    }

    .btn-warning {
        background-color: #f39c12;
        color: #fff;
    }

    .btn-warning:hover {
        background-color: #e67e22;
    }

    .btn-danger {
        background-color: #e94560;
        color: #fff;
    }

    .btn-danger:hover {
        background-color: #c0392b;
    }

    .btn-secondary {
        background-color: #7f8c8d;
        color: #fff;
    }

    .btn-secondary:hover {
        background-color: #95a5a6;
    }

    .logout-container {
        text-align: center;
        margin-top: 20px;
    }

    .footer {
        text-align: center;
        margin-top: 50px;
        font-size: 0.9rem;
        color: #ccc;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>Dashboard Admin - Data Pendonor</h2>

        <!-- Tabel Data Pendonor -->
        <table class="table table-bordered mt-4">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Gender</th>
                    <th>Alamat</th>
                    <th>Golongan Darah</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT * FROM pendonor";
                $result = mysqli_query($conn, $query);
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td class='text-center'>" . $no++ . "</td>";
                    echo "<td>" . $row['nama'] . "</td>";
                    echo "<td class='text-center'>" . $row['gender'] . "</td>";
                    echo "<td>" . $row['alamat'] . "</td>";
                    echo "<td class='text-center'>" . $row['golongan_darah'] . "</td>";
                    echo "<td>" . $row['kontak'] . "</td>";
                    echo "<td class='text-center'>
                        <a href='edit.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='delete.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus data?\");'>Hapus</a>
                    </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="logout-container">
            <a href="logout.php" class="btn btn-secondary mt-3">Logout</a>
        </div>
    </div>
    <div class="footer">
        &copy; <?php echo date("Y"); ?> Sistem Pendonor - Admin Dashboard
    </div>
</body>

</html>