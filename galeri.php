<?php include 'header.php'; ?>
<main class="container py-5">
    <h2 class="section-title">Galeri Kegiatan</h2>
    <p class="section-desc">Kumpulan dokumentasi aktivitas siswa dan sekolah.</p>
    <div class="row g-4">
        <?php
            $imgs = [
                ['file'=>'galeri1.jpg', 'desc'=>'lorem ipsum'],
                ['file'=>'galeri2.webp', 'desc'=>'lorem ipsum'],
                ['file'=>'galeri3.webp', 'desc'=>' lorem ipsum'],
                ['file'=>'galeri4.webp', 'desc'=>' lorem ipsum'],
                ['file'=>'galeri5.webp', 'desc'=>' lorem ipsum'],
                ['file'=>'galeri6.webp', 'desc'=>' lorem ipsum'],
                ['file'=>'galeri7.png', 'desc'=>' lorem ipsum'],
                ['file'=>'galeri8.jpg', 'desc'=>' lorem ipsum']
            ];

            foreach($imgs as $index => $g): 
                if(empty($g['file'])) continue;
            ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="assets/img/<?php echo $g['file']; ?>" class="card-img-top img-thumbnail" alt="Galeri" style="height: 200px; object-fit: cover; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#galeriModal<?php echo $index; ?>"
                        >
                    </div>
                </div>

                <div class="modal fade" id="galeriModal<?php echo $index; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xi">
                        <div class="modal-content border-0 bg-transparent">
                            <div class="modal-body p-0">
                                <img src="assets/img/<?php echo $g['file']; ?>" alt="Galeri" class="img-fluid w-100 rounded-top">
                                <div class="bg-white p-4 rounded-bottom shadow-sm">
                                    <p class="mb-0 text-secondary">
                                        <?php echo $g['desc']; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        <?php endforeach; ?>
    </div>
</main>
<?php include 'footer.php'; ?>
