<?php
session_start();
include 'koneksi.php';

$errors = [];

// Memproses form login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: user.php');
            }
            exit();
        } else {
            $errors[] = "Password yang Anda masukkan salah.";
        }
    } else {
        $errors[] = "Username tidak ditemukan.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Custom Design</title>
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

    .login-container {
        background: #16213e;
        border-radius: 10px;
        padding: 40px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
        width: 350px;
    }

    .login-container h2 {
        text-align: center;
        color: #e94560;
        margin-bottom: 20px;
    }

    .login-container label {
        color: #e94560;
    }

    .login-container .btn-primary {
        background-color: #e94560;
        border: none;
    }

    .login-container .btn-primary:hover {
        background-color: #f05471;
    }

    .login-container .form-control {
        background: #0f3460;
        color: #fff;
        border: 1px solid #e94560;
    }

    .login-container .form-control:focus {
        background: #1a1a2e;
        border-color: #f05471;
        box-shadow: none;
        color: #fff;
    }

    .login-container p a {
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
        <!-- Elemen dekorasi (gambar atau SVG 3D) bisa ditambahkan di sini -->
    </div>
    <div class="login-container">
        <h2>Login</h2>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
            <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <form action="login_proses.php" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username:</label>
                <input type="text" name="username" id="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password:</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
            <p class="mt-3 text-center">Belum punya akun? <a href="register.php">Daftar</a></p>
        </form>
    </div>
</body>

</html>