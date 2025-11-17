<?php
include 'koneksi.php';

$golongan_darah = '';
$alamat = '';
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $golongan_darah = $_POST['golongan_darah'];
    $alamat = $_POST['alamat'];

    $query = "SELECT * FROM pendonor WHERE golongan_darah = '$golongan_darah' AND alamat LIKE '%$alamat%'";
    $result = mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Pendonor</title>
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

    h2,
    h3 {
        color: #e94560;
        text-align: center;
        margin-bottom: 20px;
    }

    .form-label {
        color: #e94560;
    }

    .form-select,
    .form-control {
        background-color: #0f3460;
        color: #fff;
        border: 1px solid #e94560;
    }

    .form-select:focus,
    .form-control:focus {
        border-color: #f05471;
        background-color: #1a1a2e;
        box-shadow: none;
        color: #fff;
    }

    .btn-primary {
        background-color: #e94560;
        border: none;
    }

    .btn-primary:hover {
        background-color: #c0392b;
    }

    table {
        width: 100%;
        background-color: #16213e;
        color: #fff;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th,
    td {
        padding: 10px;
        border: 1px solid #e94560;
        text-align: left;
    }

    th {
        background-color: #0f3460;
    }

    tr:hover {
        background-color: #e94560;
        color: #fff;
    }

    .no-data {
        text-align: center;
        color: #f05471;
    }
    </style>
</head>

<body>
    <div class="container">
        <h2>Cari Pendonor</h2>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="golongan_darah" class="form-label">Golongan Darah</label>
                <select class="form-select" id="golongan_darah" name="golongan_darah" required>
                    <option selected>Select</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="AB">AB</option>
                    <option value="O">O</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Cari</button>
        </form>

        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <h3>Hasil Pencarian</h3>
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Golongan Darah</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td><?php echo htmlspecialchars($row['golongan_darah']); ?></td>
                    <td><?php echo htmlspecialchars($row['kontak']); ?></td>
                    <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                </tr>
                <?php endwhile; ?>
                <?php else: ?>
                <tr>
                    <td colspan="4" class="no-data">Data tidak ditemukan.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</body>

</html>