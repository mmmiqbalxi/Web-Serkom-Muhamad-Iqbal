<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require '../db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $cek = $conn->prepare("SELECT * FROM user WHERE email=?");
    $cek->bind_param("s", $email);
    $cek->execute();
    $result = $cek->get_result();

    if ($result->num_rows > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $q = $conn->prepare("INSERT INTO user (nama_user, email, password) VALUES (?, ?, ?)");
        $q->bind_param("sss", $nama, $email, $hash);
        if ($q->execute()) {
            $_SESSION['success'] = "Registrasi berhasil! Silakan login!";
            header("Location: login.php");
            exit();
        } else {
            $error = "Registrasi gagal!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h5 class="mb-3">Register Admin</h5>
                        <p class="text-muted small">Buat akun admin baru untuk website sekolah.</p>

                        <?php if (isset($error)) : ?>
                            <div class="alert alert-danger"><?= $error; ?></div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-3">
                                <input type="text" class="form-control" name="nama" placeholder="Nama" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" name="email" placeholder="Email" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control" name="password" placeholder="Password" required>
                            </div>
                            <button class="btn btn-success w-100 mb-3">Register</button>
                        </form>

                        <div class="d-flex justify-content-between">
                            <a href="login.php" class="btn btn-outline-success btn-sm">Login</a>
                            <a href="../index.php" class="btn btn-outline-success btn-sm">Kembali ke beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
