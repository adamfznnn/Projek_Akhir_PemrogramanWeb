<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Berhasil</title>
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
    <div class="decorative-circles"></div>
    <div class="success-container">
        <h1>SUCCESS!!</h1>
        <p>Selamat, data Anda telah berhasil disimpan.</p>
        <a href="user.php">Klik untuk kembali ke dashboard</a>
    </div>
</body>

</html>