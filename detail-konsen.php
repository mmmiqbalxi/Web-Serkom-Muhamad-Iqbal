<?php
$jurusan = [
    1 => [
        'nama'=>'RPL',
        'gambar'=>'https://smkn1maja.sch.id/src/img/keinformatikaan/d4bfdcd822f8beabbd58f29e72f703ce.png',
        'deskripsi'=>'lorem ipsum',
    ],
    2 => [
        'nama'=>'TKJ',
        'gambar'=>'https://smkn1maja.sch.id/src/img/keinformatikaan/738c40020a094eb8f7685bf4cfc118ec.png',
        'deskripsi'=>'lorem ipsum',
    ],
    3 => [
        'nama'=>'ATPH',
        'gambar'=>'https://smkn1maja.sch.id/src/img/keinformatikaan/91af9bda5de1d2b88e11bac75d08fb89.png',
        'deskripsi'=>'lorem ipsum',
    ],
    4 => [
        'nama'=>'TAV',
        'gambar'=>'https://smkn1maja.sch.id/src/img/keinformatikaan/3d05644f3e9975ad765107f0d92f1737.png',
        'deskripsi'=>'lorem ipsum',
    ],
];

$id = $_GET['id'] ?? null;
if($id === null || !isset($jurusan[$id])) {
    echo "Konsentrasi tidak ditemukan.";
    exit;
}
$data = $jurusan[$id];
?>

<?php include 'header.php'; ?>

<main class="container py-5">
    <div class="mx-auto text-center" style="max-width: 700px;">
        <img src="<?= $data['gambar']; ?>" alt="<?= $data['nama']; ?>" style="width: 400px; height: auto; border-radius: 10px;" class="mb-4">

        <h3 class="mb-3"><?= $data['nama']; ?></h3>
        <p class="text-muted"><?= $data['deskripsi']; ?></p>

        <a href="profil.php" class="btn btn-secondary mt-3">Kembali ke Profil</a>
    </div>
</main>

<?php include 'footer.php'; ?>