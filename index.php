<?php include 'header.php'; ?>
<?php
require 'db.php';
$res_guru = $conn->query("SELECT COUNT(*) as total FROM guru");
$total_guru = $res_guru->fetch_assoc()['total'];

$res_siswa = $conn->query("SELECT COUNT(*) as total FROM siswa");
$total_siswa = $res_siswa->fetch_assoc()['total'];
?>
<header class="hero position-relative">
    <img src="/assets/img/bg.jpeg" alt="Background" class="w-100 vh-100 object-fit-cover">

    <!-- Overlay -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0, 0, 0, 0.30)"></div>

    <div class="position-absolute top-50 start-50 translate-middle text-center text-white px-3">
        <div class="d-inline-block p-4 rounded-3" style="background: rgba(0, 0, 0, 0.10); backdrop-filter: blur(4px);">
            <!-- <div class="triangle"></div> -->
            <h1 class="display-5 fw-bold">SMKN 1 MAJA</h1>
            <p class="lead">Sekolah Maju, Berkualitas</p>
            <a href="#berita" class="btn btn-success px-4 py-2 mt-2">Lihat Selengkapnya</a>
        </div>
    </div>
</header>

<main class="container">
    <section id="berita" class="py-5 align-items-center text-center">
        <h2 class="section-title">Berita Kegiatan</h2>
        <p class="section-title">Informasi terbaru seputar kegiatan dan prestasi siswa SMKN 1 MAJA.</p>
        <div class="row g-4">
            <?php
            $berita = [
                [
                    'id' => 1,
                    'judul' => 'Pengumuman SPMB 2025',
                    'gambar' => 'assets/img/berita1.jpg',
                    'deskripsi' => 'Selamat kepada siswa yang telah diterima di SMKN 1 Maja melalui jalur SPMB 2025. Ayo bergabung bersama kami untuk meraih masa depan gemilang!'
                ],
                [
                    'id' => 2,
                    'judul' => 'Informasi Daftar Sekolah',
                    'gambar' => 'assets/img/berita2.jpg',
                    'deskripsi' => 'Pendaftaran siswa baru SMKN 1 Maja sudah dibuka. Ayo segera daftarkan diri anda untuk bergabung bersama kami.'
                ],
                [
                    'id' => 3,
                    'judul' => 'Pelepasan Siswa Kelas XII',
                    'gambar' => 'assets/img/berita3.jpg',
                    'deskripsi' => 'Selamat kepada siswa kelas XII yang telah menyelesaikan pendidikannya di SMKN 1 Maja. Semoga sukses di masa depan!'
                ],
            ];
            foreach($berita as $b): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="<?php echo $b['gambar']; ?>" class="card-img-top card-img-top-fixed" alt="Berita">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $b['judul']; ?></h5>
                        <p class="card-text small text-secondary"><?php echo $b['deskripsi']; ?></p>
                        <a href="berita-detail.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-primary">Baca</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    
    <section id="galeri" class="py-5 align-items-center text-center">
        <h2 class="section-title">Galeri Foto</h2>
        <p class="section-desc">Potret kegiatan siswa sekolah kami.</p>
        
        <div id="carouselGaleri" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner rounded-4">
                <?php
                    $gals = [
                        'assets/img/galeri1.jpg',
                        'assets/img/galeri2.webp',
                        'assets/img/galeri3.webp'
                    ];
                    foreach($gals as $i=>$g){
                        $active = $i===0 ? ' active' : '';
                        echo '<div class="carousel-item'.$active.'">';
                        echo '<img src="'.$g.'" class="d-block w-100" alt="Galeri">';
                        echo '</div>';
                    }
                    ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselGaleri" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselGaleri" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </section>

    <section id="statistik" class="py-5 text-center">
        <h2 class="section-title">Statistik Sekolah</h2>
        <p class="section-desc">Data terbaru jumlah guru dan siswa SMKN 1 MAJA.</p>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm p-4 border-0 h-100">
                    <h3 class="fw-bold display-6 text-success"><?= $total_guru; ?></h3>
                    <p class="mb-0">Jumlah Guru</p>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card shadow-sm p-4 border-0 h-100">
                    <h3 class="fw-bold display-6 text-primary"><?= $total_siswa; ?></h3>
                    <p class="mb-0">Jumlah Siswa</p>
                </div>
            </div>
        </div>
    </section>

</main>
<?php include 'footer.php'; ?>
