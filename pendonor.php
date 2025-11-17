<?php 
session_start(); 
if (!isset($_SESSION['username'])) {
    header("Location: login_proses.php");
    exit(); 
} 
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $golongan_darah = mysqli_real_escape_string($conn, $_POST['golongan_darah']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);

    // Insert data ke tabel pendonor
    $query = "INSERT INTO pendonor (nama, gender, alamat, golongan_darah, kontak) 
              VALUES ('$nama', '$gender', '$alamat', '$golongan_darah', '$kontak')";
    if (mysqli_query($conn, $query)) {
        // Redirect ke halaman sukses atau dashboard
        header("Location: pendonor_succes.php");
        exit();
    } else {
        echo "<script>alert('Gagal menyimpan data! Silakan coba lagi.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadi Pendonor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #1a1a2e;
        color: #fff;
        font-family: Arial, sans-serif;
    }

    .container {
        margin-top: 50px;
        background-color: #16213e;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0px 8px 15px rgba(0, 0, 0, 0.3);
    }

    h2 {
        color: #e94560;
        text-align: center;
        margin-bottom: 30px;
    }

    .form-label {
        color: #e94560;
    }

    .form-control {
        background-color: #0f3460;
        color: #fff;
        border: 1px solid #e94560;
    }

    .form-control:focus {
        border-color: #f05471;
        background-color: #1a1a2e;
        box-shadow: none;
        color: #fff;
    }

    .btn-success {
        background-color: #28a745;
        border: none;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .btn-back {
        margin-top: 20px;
        background-color: #e94560;
        border: none;
    }

    .btn-back:hover {
        background-color: #c0392b;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>Isi Data Pendonor</h2>
        <form action="" method="post">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap:</label>
                <input type="text" name="nama" id="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="gender" class="form-label">Jenis Kelamin:</label>
                <select name="gender" id="gender" class="form-control" required>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat:</label>
                <input type="text" name="alamat" id="alamat" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="golongan_darah" class="form-label">Golongan Darah:</label>
                <select name="golongan_darah" id="golongan_darah" class="form-control" required>
                    <option value="">Pilih Golongan Darah</option>
                    <option value="A-">A</option>
                    <option value="B">B</option>
                    <option value="AB">AB</option>
                    <option value="O+">O</option>

                </select>
            </div>
            <div class="mb-3">
                <label for="kontak" class="form-label">Nomor Kontak:</label>
                <input type="text" name="kontak" id="kontak" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Submit</button>
            <a href="user.php" class="btn btn-back w-100 mt-3">Kembali ke Dashboard</a>
        </form>
    </div>
</body>

</html>