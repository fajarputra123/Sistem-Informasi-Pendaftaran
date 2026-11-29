<?php
require 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $no_hp    = trim($_POST['no_hp']);
    $password = $_POST['password'];

    // Cek apakah email sudah ada di tabel akun_siswa
    $cek = mysqli_prepare($conn, "SELECT id FROM akun_siswa WHERE email = ?");
    mysqli_stmt_bind_param($cek, "s", $email);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);

    if (mysqli_stmt_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar. Silakan gunakan email lain.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO akun_siswa (nama, email, no_hp, password) VALUES (?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $no_hp, $hashed);

        if (mysqli_stmt_execute($stmt)) {
            // Kembali ke halaman login awal
            header("Location: login.php?status=sukses_daftar");
            exit;
        } else {
            $error = "Gagal menyimpan akun ke database.";
        }
        mysqli_stmt_close($stmt);
    }
    mysqli_stmt_close($cek);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Signup - Nexus School</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .signup-wrapper {
            width: 100%;
            max-width: 390px;
        }

        .signup-title {
            color: #1f3bb3;
            font-size: 32px;
            font-weight: 700;
            margin: 0 0 6px 0;
            letter-spacing: -0.3px;
            text-align: center;
        }

        .signup-subtitle {
            color: #8c8c8c;
            font-size: 13px;
            margin: 0 0 28px 0;
            text-align: center;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 16px;
        }

        .input-group-custom i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9e9e9e;
            font-size: 18px;
            pointer-events: none;
        }

        .input-group-custom input {
            width: 100%;
            height: 50px;
            padding: 12px 16px 12px 46px;
            border: 1px solid #e2e4e8;
            border-radius: 10px;
            font-size: 14px;
            color: #222;
            background-color: #fff;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-group-custom input::placeholder {
            color: #a3a3a3;
        }

        .input-group-custom input:focus {
            border-color: #1f3bb3;
            box-shadow: 0 0 0 3px rgba(31, 59, 179, 0.1);
        }

        .btn-signup {
            width: 100%;
            height: 50px;
            margin-top: 8px;
            background-color: #1f3bb3;
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-signup:hover {
            background-color: #172e8c;
        }

        .back-login {
            text-align: center;
            margin-top: 18px;
            font-size: 13px;
            color: #6c757d;
        }

        .back-login a {
            color: #1f3bb3;
            font-weight: 600;
            text-decoration: none;
        }

        .back-login a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="signup-wrapper">
        <h1 class="signup-title">Student Signup</h1>
        <p class="signup-subtitle">Hey enter your details to create your account</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="input-group-custom">
                <i class="bi bi-person"></i>
                <input type="text" name="nama" placeholder="Enter your Name" required>
            </div>

            <div class="input-group-custom">
                <i class="bi bi-lock"></i>
                <input type="email" name="email" placeholder="Enter your Email" required>
            </div>

            <div class="input-group-custom">
                <i class="bi bi-person"></i>
                <input type="tel" name="no_hp" placeholder="Enter your Phone" required>
            </div>

            <div class="input-group-custom">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" placeholder="Create Password" minlength="6" required>
            </div>

            <button type="submit" class="btn-signup">Sign up</button>
        </form>

        <p class="back-login">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </div>

</body>
</html>