<?php
$berita = [
    1 => [
        'judul'=>'Pengumuman SPMB 2025',
        'gambar'=>'assets/img/berita1.jpg',
        'deskripsi'=>'Selamat kepada siswa yang telah diterima di SMKN 1 Maja melalui jalur SPMB 2025. Ayo bergabung bersama kami untuk meraih masa depan gemilang!'
    ],
    2 => [
        'judul'=>'Informasi Daftar Sekolah',
        'gambar'=>'assets/img/berita2.jpg',
        'deskripsi'=>'Pendaftaran siswa baru SMKN 1 Maja sudah dibuka. Ayo segera daftarkan diri anda untuk bergabung bersama kami.'
    ],
    3 => [
        'judul'=>'Pelepasan Siswa Kelas XII',
        'gambar'=>'assets/img/berita3.jpg',
        'deskripsi'=>'Selamat kepada siswa kelas XII yang telah menyelesaikan pendidikannya di SMKN 1 Maja. Semoga sukses di masa depan!'
    ],
];

$id = $_GET['id'] ?? null;
if(!$id || !isset($berita[$id])){
    echo "Berita tidak ditemukan.";
    exit;
}
$data = $berita[$id];
?>

<?php include 'header.php'; ?>

<main class="container py-5">
    <div class="mx-auto text-center" style="max-width: 700px;">
        <img src="<?= $data['gambar'] ?>" alt="<?= $data['judul'] ?>" class="mb-4" style="width: 400px; height:auto; border-radius: 10px;">
        <h3 class="mb-3"><?= $data['judul'] ?></h3>
        <p class="text-muted"><?= $data['deskripsi'] ?></p>

        <a href="index.php#berita" class="btn btn-secondary mt-3">Kembali ke Berita</a>
    </div>
</main>

<?php include 'footer.php'; ?>
