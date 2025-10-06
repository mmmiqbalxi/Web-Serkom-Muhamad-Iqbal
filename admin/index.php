<?php
session_start();

// prevent back history
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// ...existing code...
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
$nama_admin = $_SESSION['admin'];

// koneksi database
require '../db.php';

// Ambil jumlah guru
$res_guru = $conn->query("SELECT COUNT(*) as total FROM guru");
$jumlah_guru = $res_guru->fetch_assoc()['total'];

// Ambil jumlah siswa
$res_siswa = $conn->query("SELECT COUNT(*) as total FROM siswa");
$jumlah_siswa = $res_siswa->fetch_assoc()['total'];

// Ambil jumlah user
$res_user = $conn->query("SELECT COUNT(*) as total FROM user");
$jumlah_user = $res_user->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SMKN 1 MAJA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 bg-dark text-white min-vh-100">
                <h3 class="p-3">Admin Panel</h3>
                <a href="index.php" class="d-block p-2 text-decoration-none text-white text-white">Dashboard</a>
                <a href="guru.php" class="d-block p-2 text-decoration-none text-white">Data Guru</a>
                <a href="siswa.php" class="d-block p-2 text-decoration-none text-white">Data Siswa</a>
                <a href="user.php" class="d-block p-2 text-decoration-none text-white">Data User</a>
                <a href="logout.php" class="d-block p-2 text-decoration-none text-white">Logout</a>
            </nav>

            <!-- Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 content">
                <h2 class="mb-4">Selamat Datang, <?= htmlspecialchars($nama_admin) ?></h2>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card shadow-sm text-center p-4">
                            <h5 class="card-title">Guru</h5>
                            <p class="card-text">Kelola data guru sekolah.</p>
                            <a href="guru.php" class="btn btn-primary">Kelola Guru</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm text-center p-4">
                            <h5 class="card-title">Siswa</h5>
                            <p class="card-text">Kelola data siswa sekolah.</p>
                            <a href="siswa.php" class="btn btn-primary">Kelola Siswa</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm text-center p-4">
                            <h5 class="card-title">User</h5>
                            <p class="card-text">Kelola data user sistem.</p>
                            <a href="user.php" class="btn btn-primary">Kelola User</a>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Data -->
                <div class="mt-5">
                    <h4>Ringkasan Data</h4>
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="card text-bg-primary shadow-sm text-center p-3">
                                <h5>Jumlah Guru</h5>
                                <h2><?= $jumlah_guru ?></h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-bg-success shadow-sm text-center p-3">
                                <h5>Jumlah Siswa</h5>
                                <h2><?= $jumlah_siswa ?></h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card text-bg-info shadow-sm text-center p-3">
                                <h5>Jumlah User</h5>
                                <h2><?= $jumlah_user ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
