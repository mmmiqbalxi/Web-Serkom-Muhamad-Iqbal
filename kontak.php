<?php include 'header.php'; include 'db.php'; ?>
<main class="container py-5">
    <h2 class="section-title">Kontak</h2>
    <p class="section-desc">Hubungi kami atau sampaikan saran Anda melalui formulir berikut.</p>
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="p-4 border rounded-3 h-100">
                <h5 class="fw-bold mb-3">Alamat</h5>
                <p class="mb-2">Jl. Pasukan Sindangkasih No. 6, 45461 Maja Selatan, Jawa Barat</p>
                <p class="mb-2">Telepon: (021) 123-4567</p>
                <p class="mb-2">WhatsApp: 0812-3456-7890</p>
                <div class="ratio ratio-16x9 rounded overflow-hidden">
                    <iframe src="https://maps.google.com/maps?q=smkn1maja&t=&z=13&ie=UTF8&iwloc=&output=embed" allowfullscreen></iframe>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="p-4 border rounded-3 h-100">
                <h5 class="fw-bold mb-3">Kotak Saran</h5>
                <?php if(isset($_GET['s']) && $_GET['s']==='ok'): ?>
                    <div class="alert alert-success">Terima kasih, saran Anda telah tersimpan.</div>
                <?php endif; ?>
                <form method="post" action="process_saran.php">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input class="form-control" name="nama" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" placeholder="Masukkan email Anda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan</label>
                        <textarea class="form-control" name="pesan" rows="5" placeholder="Masukkan pesan/saran Anda" required></textarea>
                    </div>
                    <button class="btn btn-success px-4">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</main>
<?php include 'footer.php'; ?>
