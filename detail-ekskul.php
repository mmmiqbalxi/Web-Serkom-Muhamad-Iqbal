<?php
$ekskul = [
    1 => [
        'judul'=>'PMR',
        'gambar'=>'assets/img/ekskul_pmr.jpg',
        'deskripsi'=>'lorem ipsum',
    ],
    2 => [
        'judul'=>'PKS',
        'gambar'=>'assets/img/ekskul_pks.jpg',
        'deskripsi'=>'lorem ipsum',
    ],
    3 => [
        'judul'=>'Paskibra',
        'gambar'=>'assets/img/ekskul_paskibra.jpg',
        'deskripsi'=>'lorem ipsum',
    ],
    4 => [
        'judul'=>'Pramuka',
        'gambar'=>'assets/img/ekskul_pramuka.jpg',
        'deskripsi'=>'lorem ipsum',
    ],
    5 => [
        'judul'=>'Pencak Silat',
        'gambar'=>'assets/img/ekskul_pencaksilat.jpg',
        'deskripsi'=>'lorem ipsum',
    ],
    6 => [
        'judul'=>'English Club',
        'gambar'=>'assets/img/ekskul_english.jpg',
        'deskripsi'=>'lorem ipsum',
    ],
    7 => [
        'judul'=>'Pecinta Alam',
        'gambar'=>'assets/img/ekskul_pala.jpg',
        'deskripsi'=>'lorem ipsum',
    ],
    8 => [
        'judul'=>'Badminton',
        'gambar'=>'assets/img/ekskul_badminton.jpg',
        'deskripsi'=>'lorem ipsum',
    ],
    9 => [
        'judul'=>'Futsal',
        'gambar'=>'assets/img/ekskul_futsal.jpg',
        'deskripsi'=>'lorem ipsum',
    ],
];

$id = $_GET['id'] ?? null;
if($id === null || !isset($ekskul[$id])) {
    echo "Ekstrakurikuler tidak ditemukan.";
    exit;
}
$data = $ekskul[$id];
?>

<?php include 'header.php'; ?>

<main class="container py-5">
    <div class="mx-auto text-center" style="max-width: 700px;">
        <img src="<?= $data['gambar']; ?>" alt="<?= $data['judul']; ?>" style="width: 400px; height: auto; border-radius: 10px;" class="mb-4">

        <h3 class="mb-3"><?= $data['judul']; ?></h3>
        <p class="text-muted"><?= $data['deskripsi']; ?></p>

        <a href="ekstrakulikuler.php" class="btn btn-secondary mt-3">Kembali ke Ekstrakulikuler</a>
    </div>
</main>

<?php include 'footer.php'; ?>