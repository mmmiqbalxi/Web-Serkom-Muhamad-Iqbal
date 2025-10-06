<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

// Hapus siswa
if (isset($_GET['hapus'])) {
    $NIS = $_GET['hapus'];
    $conn->query("DELETE FROM siswa WHERE NIS='$NIS'");
    header("Location: siswa.php");
    exit;
}

// Tambah siswa
if (isset($_POST['tambah'])) {
    $NIS = $_POST['NIS'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $conn->query("INSERT INTO siswa (NIS, nama, kelas) VALUES ('$NIS', '$nama', '$kelas')");
    header("Location: siswa.php");
    exit;
}

// Edit siswa
if (isset($_POST['edit'])) {
    $NIS = $_POST['NIS'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $conn->query("UPDATE siswa SET nama='$nama', kelas='$kelas' WHERE NIS='$NIS'");
    header("Location: siswa.php");
    exit;
}

// Search data
$keyword = isset($_GET['search']) ? $_GET['search'] : "";
if ($keyword != "") {
    $result = $conn->query("SELECT * FROM siswa 
                            WHERE NIS LIKE '%$keyword%' 
                               OR nama LIKE '%$keyword%' 
                               OR kelas LIKE '%$keyword%' 
                            ORDER BY nama ASC");
} else {
    $result = $conn->query("SELECT * FROM siswa ORDER BY nama ASC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 bg-dark text-white min-vh-100">
                <h3 class="p-3">Admin Panel</h3>
                <a href="index.php" class="d-block p-2 text-decoration-none text-white">Dashboard</a>
                <a href="guru.php" class="d-block p-2 text-decoration-none text-white">Data Guru</a>
                <a href="siswa.php" class="d-block p-2 text-decoration-none text-white bg-secondary">Data Siswa</a>
                <a href="user.php" class="d-block p-2 text-decoration-none text-white">Data User</a>
                <a href="logout.php" class="d-block p-2 text-decoration-none text-white">Logout</a>
            </nav>

            <!-- Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 p-4">
                <h2 class="mb-4">Data Siswa</h2>
                
                <!-- Search data -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">Tambah Siswa</button>
                    
                    <form method="GET" class="d-flex" role="search">
                        <input class="form-control me-2" type="search" name="search" placeholder="Cari data siswa..." value="<?= htmlspecialchars($keyword) ?>">
                        <button class="btn btn-outline-primary" type="submit">Cari</button>
                    </form>
                </div>

                <div class="card shadow-sm p-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['NIS'] ?></td>
                                        <td><?= $row['nama'] ?></td>
                                        <td><?= $row['kelas'] ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['NIS'] ?>">Edit</button>
                                            <a href="siswa.php?hapus=<?= $row['NIS'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                    <div class="modal fade" id="editModal<?= $row['NIS'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="post">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Siswa</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="NIS" value="<?= $row['NIS'] ?>">
                                                        <div class="mb-3">
                                                            <label>Nama</label>
                                                            <input type="text" name="nama" class="form-control" value="<?= $row['nama'] ?>" required>
                                                    </div>
                                                        <div class="mb-3">
                                                            <label>Kelas</label>
                                                            <input type="text" name="kelas" class="form-control" value="<?= $row['kelas'] ?>" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" name="edit" class="btn btn-success">Simpan</button>
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Siswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label>NIS</label><input type="text" name="NIS" class="form-control" required></div>
                        <div class="mb-3"><label>Nama</label><input type="text" name="nama" class="form-control" required></div>
                        <div class="mb-3"><label>Kelas</label><input type="text" name="kelas" class="form-control" required></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
