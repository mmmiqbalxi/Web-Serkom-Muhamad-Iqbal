<?php
// Koneksi ke database
require 'db.php';
include 'header.php';

// ambil data guru
$guru = $conn->query("SELECT * FROM guru ORDER BY nama ASC");

// ambil data siswa
$siswa = $conn->query("SELECT * FROM siswa ORDER BY nama ASC");
?>
    <!-- Konten -->
    <div class="container my-5">
        <h2 class="section-title">Profil Sekolah</h2>
        <p class="section-desc">SMKN 1 MAJA adalah lembaga pendidikan yang berkomitmen untuk mencetak lulusan yang siap kerja dan berwirausaha di bidang teknologi informasi dan komunikasi.</p>

        <!-- Data Profil -->
        <div class="card shadow-sm p-4 mb-5">
            <table class="table table-bordered">
                <tr>
                    <th>Nama Sekolah</th>
                    <td>SMKN 1 MAJA</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>Jl. Raya Maja No. 1, Maja</td>
                </tr>
                <tr>
                    <th>Akreditasi</th>
                    <td>A</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>info@smkn1maja.sch.id</td>
                </tr>
                <tr>
                    <th>No. telp</th>
                    <td>(0254) 123456</td>
                </tr>
            </table>
        </div>

        <!-- Visi & Misi -->
        <h3 class="mb-3">Visi & Misi Sekolah</h3>
        <div class="card shadow-sm p-4 mb-5">
            <div class="row">
                <div class="col-md-4 mb-3 mb-md-0">
                    <h5 class="text-center fw-bold">VISI</h5>
                    <p class="text-center fst-italic">
                        "Terwujudnya SMKN 1 MAJA yang Unggul, Mandiri, dan Berkarakter dalam Menghasilkan Lulusan Siap Kerja dan Berwirausaha di Bidang Teknologi Informasi dan Komunikasi pada Tahun 2025"
                    </p>
                </div>
                <div class="col-md-8">
                    <h5 class="fw-bold">MISI</h5>
                    <ol class="mb-0">
                        <li>Mengembangkan Kurikulum yang Relevan dengan Kebutuhan Industri</li>
                        <li>Meningkatkan Kualitas Pengajaran Melalui Pelatihan dan Sertifikasi Guru</li>
                        <li>Memfasilitasi Siswa untuk Mengikuti Kompetisi di Bidang Teknologi Informasi</li>
                        <li>Membangun Kerjasama dengan Industri untuk Program Magang dan Penempatan Kerja</li>
                        <li>Mendorong Kegiatan Ekstrakurikuler yang Mendukung Pengembangan Soft Skills Siswa</li>
                        <li>Meningkatkan Sarana dan Prasarana Sekolah untuk Mendukung Proses Belajar Mengajar</li>
                        <li>Mengembangkan Program Wirausaha bagi Siswa</li>
                        <li>Meningkatkan Kesadaran Lingkungan dan Tanggung Jawab Sosial di Kalangan Siswa</li>
                        <li>Membangun Budaya Sekolah yang Positif dan Inklusif</li>
                        <li>Meningkatkan Keterlibatan Orang Tua dan Masyarakat dalam Proses Pendidikan</li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Konsentrasi Keahlian -->
        <main class="container py-5">
            <h2 class="section-title">Konsentrasi Keahlian</h2>
            <p class="section-desc">Pengembangan minat dan bakat siswa melalui berbagai jurusan.</p>

        <div class="row g-4">
            <?php
            $eks = [
                [
                    'id' => 1,
                    'nama' => 'RPL',
                    'gambar' => 'https://smkn1maja.sch.id/src/img/keinformatikaan/d4bfdcd822f8beabbd58f29e72f703ce.png',
                    'deskripsi' => 'test'
                ],
                [
                    'id' => 2,
                    'nama' => 'TKJ',
                    'gambar' => 'https://smkn1maja.sch.id/src/img/keinformatikaan/738c40020a094eb8f7685bf4cfc118ec.png',
                    'deskripsi' => 'test'
                ],
                [
                    'id' => 3,
                    'nama' => 'ATPH',
                    'gambar' => 'https://smkn1maja.sch.id/src/img/keinformatikaan/91af9bda5de1d2b88e11bac75d08fb89.png',
                    'deskripsi' => 'test'
                ],
                [
                    'id' => 4,
                    'nama' => 'TAV',
                    'gambar' => 'https://smkn1maja.sch.id/src/img/keinformatikaan/3d05644f3e9975ad765107f0d92f1737.png',
                    'deskripsi' => 'test'
                ],
            ];
            
            foreach ($eks as $e): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 text-center">
                        <img src="<?php echo $e['gambar']; ?>" class="card-img-top card-img-top-fixed" alt="<?php echo $e['nama']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $e['nama']; ?></h5>
                            <p class="card-text small text-secondary"><?php echo $e['deskripsi']; ?></p>
                            <a href="detail-konsen.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
        </div>
        </main>

        <!-- Daftar Guru -->
        <h3 class="mb-3">Daftar Guru</h3>
        <div class="card shadow-sm p-4 mb-5">
            <div class="table-responsive">
                <table class="table table-striped table-bordered text-center align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $guru->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['NIP'] ?></td>
                                <td><?= $row['nama'] ?></td>
                                <td><?= $row['jabatan'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Daftar Siswa -->
        <h3 class="mb-3">Daftar Siswa</h3>
        <div class="card shadow-sm p-4 mb-5">
            <div class="table-responsive">
                <table class="table table-striped table-bordered text-center align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $siswa->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['NIS'] ?></td>
                                <td><?= $row['nama'] ?></td>
                                <td><?= $row['kelas'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?php include 'footer.php'; ?>
