<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$sukses = (isset($_GET['status']) && $_GET['status'] === 'sukses_daftar')
          ? "Akun berhasil dibuat! Silakan login." : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, nama, password FROM akun_siswa WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_nama'] = $user['nama'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Email tidak ditemukan.";
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NEXUS SCHOOL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background:
                linear-gradient(rgba(15, 30, 60, 0.55),
                                rgba(15, 30, 60, 0.55)),
                url('images/login-sekolah.jpeg');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            background: white;
            width: 400px;
            max-width: 92%;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.08);
        }

        h2 {
            color: #1c2945;
            font-weight: bold;
        }

        .btn-login {
            background: #2861f5;
            color: white;
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
        }

        .btn-login:hover {
            background: #174bd0;
            color: white;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <h2 class="text-center">NEXUS SCHOOL</h2>
        <p class="text-center text-secondary mb-4">
            Silakan login ke akun Anda
        </p>

        <?php if ($sukses): ?>
            <div class="alert alert-success text-center py-2">
                <?= htmlspecialchars($sukses) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger text-center py-2">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                       class="form-control"
                       placeholder="Masukkan email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control"
                       placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-login">
                Login
            </button>

        </form>

        <p class="text-center mt-4">
            Belum punya akun?
            <a href="daftarsekarang.php">Daftar sekarang</a>
        </p>

        <div class="text-center mt-3">
            <a href="index.php" class="text-secondary">
                Kembali ke halaman utama
            </a>
        </div>
    </div>

</body>
</html>