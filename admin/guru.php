<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../db.php';

// Hapus data guru
if (isset($_GET['hapus'])) {
    $NIP = $_GET['hapus'];
    $conn->query("DELETE FROM guru WHERE NIP='$NIP'");
    header("Location: guru.php");
    exit;
}
// Tambah data guru
if (isset($_POST['tambah'])) {
    $NIP = $_POST['NIP'];
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $conn->query("INSERT INTO guru (NIP, nama, jabatan) VALUES ('$NIP', '$nama', '$jabatan')");
    header("Location: guru.php");
    exit;
}

// Edit data guru
if (isset($_POST['edit'])) {
    $NIP = $_POST['NIP'];
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $conn->query("UPDATE guru SET nama='$nama', jabatan='$jabatan' WHERE NIP='$NIP'");
    header("Location: guru.php");
    exit;
}

// Search data
$keyword = isset($_GET['search']) ? $_GET['search'] : "";
if ($keyword != "") {
    $result = $conn->query("SELECT * FROM guru 
                            WHERE nama LIKE '%$keyword%' 
                               OR NIP LIKE '%$keyword%' 
                               OR jabatan LIKE '%$keyword%' 
                            ORDER BY nama ASC");
} else {
    $result = $conn->query("SELECT * FROM guru ORDER BY nama ASC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Guru - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 bg-dark text-white min-vh-100">
                <h3 class="p-3">Admin Panel</h3>
                <a href="index.php" class="d-block p-2 text-decoration-none text-white">Dashboard</a>
                <a href="guru.php" class="d-block p-2 text-decoration-none text-white bg-secondary">Data Guru</a>
                <a href="siswa.php" class="d-block p-2 text-decoration-none text-white">Data Siswa</a>
                <a href="user.php" class="d-block p-2 text-decoration-none text-white">Data User</a>
                <a href="logout.php" class="d-block p-2 text-decoration-none text-white">Logout</a>
            </nav>

            <!-- Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 content">
                <h2 class="mb-4">Data Guru</h2>

                <!-- Tombol Tambah -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">Tambah Guru</button>
                    
                    <form method="GET" class="d-flex" role="search">
                        <input class="form-control me-2" type="search" name="search" placeholder="Cari data guru..." value="<?= htmlspecialchars($keyword) ?>">
                        <button class="btn btn-outline-primary" type="submit">Cari</button>
                    </form>
                </div>

                <!-- Tabel Data Guru -->
                <div class="card shadow-sm p-3">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>NIP</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $row['NIP'] ?></td>
                                        <td><?= $row['nama'] ?></td>
                                        <td><?= $row['jabatan'] ?></td>
                                        <td class="text-center">
                                            <!-- Tombol Edit -->
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['NIP'] ?>">Edit</button>
                                            <!-- Tombol Hapus -->
                                            <a href="guru.php?hapus=<?= $row['NIP'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin ingin menghapus data ini?')">Hapus</a>
                                        </td>
                                    </tr>

                                    <!-- Modal Edit -->
                                     <div class="modal fade" id="editModal<?= $row['NIP'] ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="post">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Guru</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="NIP" value="<?= $row['NIP'] ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label">Nama</label>
                                                            <input type="text" class="form-control" name="nama" value="<?= $row['nama'] ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Jabatan</label>
                                                            <input type="text" class="form-control" name="jabatan" value="<?= $row['jabatan'] ?>" required>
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
                        <h5 class="modal-title">Tambah Guru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>NIP</label>
                            <input type="text" class="form-control" name="NIP" required>
                        </div>
                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label>Jabatan</label>
                            <input type="text" class="form-control" name="jabatan" required>
                        </div>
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
