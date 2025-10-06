<?php include 'header.php'; ?>
<main class="container py-5">
    <h2 class="section-title">Ekstrakurikuler</h2>
    <p class="section-desc">Pengembangan minat dan bakat siswa melalui berbagai kegiatan.</p>
    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-4">
        <?php
            $eks = [
                [
                    'id' => 1,
                    'nama' => 'PMR',
                    'gambar' => 'assets/img/ekskul_pmr.jpg',
                    'deskripsi' => 'Pelatihan pertolongan pertama dan kegiatan sosial untuk menumbuhkan kepedulian dan tanggung jawab.',
                ],
                [
                    'id' => 2,
                    'nama' => 'PKS',
                    'gambar' => 'assets/img/ekskul_pks.jpg',
                    'deskripsi' => 'Kegiatan patroli keamanan sekolah untuk menciptakan lingkungan yang aman dan nyaman.',
                ],
                [
                    'id' => 3,
                    'nama' => 'Paskibra',
                    'gambar' => 'assets/img/ekskul_paskibra.jpg',
                    'deskripsi' => 'Latihan dan upacara bendera untuk menumbuhkan rasa disiplin dan tanggung jawab.',
                ],
                [
                    'id' => 4,
                    'nama' => 'Pramuka',
                    'gambar' => 'assets/img/ekskul_pramuka.jpg',
                    'deskripsi' => 'Kegiatan kepramukaan untuk mengembangkan keterampilan, kepemimpinan, dan jiwa sosial.',
                ],
                [
                    'id' => 5,
                    'nama' => 'Pencak Silat',
                    'gambar' => 'assets/img/ekskul_pencaksilat.jpg',
                    'deskripsi' => 'Latihan dan pertandingan pencak silat untuk meningkatkan kebugaran dan kerja sama tim.',
                ],
                [
                    'id' => 6,
                    'nama' => 'English Club',
                    'gambar' => 'assets/img/ekskul_english.jpg',
                    'deskripsi' => 'Kegiatan belajar bahasa Inggris melalui diskusi, permainan, dan latihan berbicara.',
                ],
                [
                    'id' => 7,
                    'nama' => 'Pecinta Alam',
                    'gambar' => 'assets/img/ekskul_pala.jpg',
                    'deskripsi' => 'Kegiatan pencinta alam untuk mengembangkan rasa cinta terhadap lingkungan dan alam.',
                ],
                [
                    'id' => 8,
                    'nama' => 'Badminton',
                    'gambar' => 'assets/img/ekskul_badminton.jpg',
                    'deskripsi' => 'Latihan dan pertandingan badminton untuk meningkatkan kebugaran dan kerja sama tim.',
                ],
                [
                    'id' => 9,
                    'nama' => 'Futsal',
                    'gambar' => 'assets/img/ekskul_futsal.jpg',
                    'deskripsi' => 'Latihan dan pertandingan futsal untuk meningkatkan kebugaran dan kerja sama tim.',
                ]
            ];
            foreach($eks as $e): ?>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="<?php echo $e['gambar']; ?>" class="card-img-top card-image-top-fixed" alt="<?php echo $e['nama']; ?>">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo $e['nama']; ?></h5>
                        <p class="card-text small text-secondary"><?php echo $e['deskripsi']; ?></p>
                        <a href="detail-ekskul.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-outline-primary">Detail</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>
<?php include 'footer.php'; ?>