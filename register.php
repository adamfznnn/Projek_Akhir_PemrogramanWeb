<?php
include 'koneksi.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    if ($password !== $confirm_password) {
        $errors[] = "Password dan konfirmasi password tidak cocok!";
    }

    $check_query = "SELECT * FROM users WHERE email='$email' OR username='$username'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $errors[] = "Email atau username sudah terdaftar. Silakan gunakan email atau username lain.";
    }

    if (empty($errors)) {
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO users (nama, email, username, password, role) 
              VALUES ('$nama', '$email', '$username', '$hashed_password', 'user')";

    if (mysqli_query($conn, $query)) {
        // Kode modifikasi "Registrasi Berhasil" dimulai di sini
        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Registrasi Berhasil</title>
            <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
            <style>
                body {
                    background-color: #1a1a2e;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                    color: #fff;
                }

                .success-container {
                    text-align: center;
                    background: #16213e;
                    padding: 40px;
                    border-radius: 10px;
                    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
                    width: 400px;
                    animation: fadeIn 1s ease-in-out;
                }

                .success-container h1 {
                    font-size: 2.5rem;
                    color: #e94560;
                }

                .success-container p {
                    font-size: 1.2rem;
                    margin-top: 15px;
                }

                .success-container a {
                    text-decoration: none;
                    font-weight: bold;
                    color: #fff;
                    background-color: #e94560;
                    padding: 10px 20px;
                    border-radius: 5px;
                    transition: background-color 0.3s;
                }

                .success-container a:hover {
                    background-color: #f05471;
                }

                @keyframes fadeIn {
                    from {
                        opacity: 0;
                        transform: scale(0.9);
                    }
                    to {
                        opacity: 1;
                        transform: scale(1);
                    }
                }

                .decorative-circles {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    z-index: -1;
                    background: radial-gradient(circle at center, rgba(233, 69, 96, 0.2), rgba(0, 0, 0, 0.8));
                }
            </style>
        </head>
        <body>
            <div class='decorative-circles'></div>
            <div class='success-container'>
                <h1>Registrasi Berhasil!</h1>
                <p>Selamat, akun Anda telah berhasil dibuat.</p>
                <a href='login_proses.php'>Klik di sini untuk login</a>
            </div>
        </body>
        </html>
        ";
        exit(); // Berhenti setelah menampilkan pesan sukses
        // Kode modifikasi berakhir di sini
    } else {
        $errors[] = "Terjadi kesalahan saat menyimpan data. Silakan coba lagi.";
    }
}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Custom Design</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-color: #1a1a2e;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        color: #fff;
    }

    .register-container {
        background: #16213e;
        border-radius: 10px;
        padding: 40px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
        width: 400px;
    }

    .register-container h2 {
        text-align: center;
        color: #e94560;
        margin-bottom: 20px;
    }

    .register-container label {
        color: #e94560;
    }

    .register-container .btn-primary {
        background-color: #e94560;
        border: none;
    }

    .register-container .btn-primary:hover {
        background-color: #f05471;
    }

    .register-container .form-control {
        background: #0f3460;
        color: #fff;
        border: 1px solid #e94560;
    }

    .register-container .form-control:focus {
        background: #1a1a2e;
        border-color: #f05471;
        box-shadow: none;
        color: #fff;
    }

    .register-container p a {
        color: #f05471;
    }

    .decorative-cubes {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: -1;
    }
    </style>
</head>

<body>
    <div class="decorative-cubes">
        <!-- Elemen dekorasi tambahan -->
    </div>
    <div class="register-container">
        <h2>Register</h2>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
            <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form action="register.php" method="post">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap:</label>
                <input type="text" name="nama" id="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Username:</label>
                <input type="text" name="username" id="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Konfirmasi Password:</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Daftar</button>
            <p class="mt-3 text-center">Sudah punya akun? <a href="login_proses.php">Login</a></p>
        </form>
    </div>
</body>

</html>