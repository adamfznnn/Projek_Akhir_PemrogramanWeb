<?php
session_start();
include 'koneksi.php';

// Cek apakah admin sudah login
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login_proses.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT * FROM pendonor WHERE id=$id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $gender = $_POST['gender'];
    $alamat = $_POST['alamat'];
    $golongan_darah = $_POST['golongan_darah'];
    $kontak = $_POST['kontak'];

    $query = "UPDATE pendonor SET nama='$nama', gender='$gender', alamat='$alamat', golongan_darah='$golongan_darah', kontak='$kontak' WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        header("Location: admin.php");
    } else {
        echo "Terjadi kesalahan: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pendonor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #1a1a2e;
        color: #fff;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }

    h2 {
        color: #e94560;
        text-align: center;
        margin-bottom: 30px;
    }

    .container {
        margin-top: 50px;
        padding: 20px;
        background-color: #16213e;
        border-radius: 10px;
        box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.3);
    }

    .form-label {
        font-weight: bold;
        color: #e94560;
    }

    .btn-primary {
        background-color: #28a745;
        border: none;
    }

    .btn-primary:hover {
        background-color: #218838;
    }

    .btn-secondary {
        background-color: #7f8c8d;
        border: none;
        color: #fff;
    }

    .btn-secondary:hover {
        background-color: #95a5a6;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="text-center mb-4">Edit Data Pendonor</h2>
        <form method="post">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama:</label>
                <input type="text" name="nama" id="nama" class="form-control" value="<?= $row['nama']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="gender" class="form-label">Gender:</label>
                <select name="gender" id="gender" class="form-control">
                    <option value="Laki-laki" <?= $row['gender'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                    <option value="Perempuan" <?= $row['gender'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat:</label>
                <input type="text" name="alamat" id="alamat" class="form-control" value="<?= $row['alamat']; ?>"
                    required>
            </div>
            <div class="mb-3">
                <label for="golongan_darah" class="form-label">Golongan Darah:</label>
                <select name="golongan_darah" id="golongan_darah" class="form-control">
                    <option value="A" <?= $row['golongan_darah'] == 'A' ? 'selected' : ''; ?>>A</option>
                    <option value="B" <?= $row['golongan_darah'] == 'B' ? 'selected' : ''; ?>>B</option>
                    <option value="AB" <?= $row['golongan_darah'] == 'AB' ? 'selected' : ''; ?>>AB</option>
                    <option value="O" <?= $row['golongan_darah'] == 'O' ? 'selected' : ''; ?>>O</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="kontak" class="form-label">Kontak:</label>
                <input type="text" name="kontak" id="kontak" class="form-control" value="<?= $row['kontak']; ?>"
                    required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Simpan</button>
            <a href="admin.php" class="btn btn-secondary mt-3 w-100">Kembali</a>
        </form>
    </div>
</body>

</html>