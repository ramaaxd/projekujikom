<?php include 'header.php'; ?>
<section class="hero-small">
    <div class="container text-center">
        <h1 class="display-5 fw-bold">Kontak Kami</h1>
        <p class="lead">Hubungi kami atau sampaikan saran Anda melalui formulir berikut.</p>
    </div>
</section>

<main class="container py-5">
    <div class="row g-4">
        <!-- Info Kontak -->
        <div class="col-lg-5">
            <div class="contact-info p-4 border rounded-3 h-100 shadow-sm">
                <h5 class="fw-bold mb-3">Informasi Kontak</h5>
                <p class="mb-2"><i class="bi bi-geo-alt-fill text-primary me-2"></i>Jl. Pendidikan No. 1, Kota Merdeka
                </p>
                <p class="mb-2"><i class="bi bi-telephone-fill text-primary me-2"></i>(021) 555-1234</p>
                <p class="mb-3"><i class="bi bi-whatsapp text-success me-2"></i>0812-3456-7890</p>
                <div class="ratio ratio-16x9 rounded overflow-hidden">
                    <iframe src="https://maps.google.com/maps?q=jakarta&t=&z=13&ie=UTF8&iwloc=&output=embed"
                        allowfullscreen></iframe>
                </div>
            </div>
        </div>

        <!-- Form Kotak Saran -->
        <div class="col-lg-7">
            <div class="p-4 border rounded-3 h-100 shadow-sm">
                <h5 class="fw-bold mb-3">Kotak Saran</h5>
                <?php if (isset($_GET['s']) && $_GET['s'] === 'ok'): ?>
                    <div class="alert alert-success">✅ Terima kasih, saran Anda telah tersimpan.</div>
                <?php endif; ?>

                <form method="post" action="process_saran.php" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input name="nama" class="form-control" required>
                        <div class="invalid-feedback">Nama wajib diisi</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" required>
                        <div class="invalid-feedback">Masukkan email valid</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan/Saran</label>
                        <textarea name="pesan" class="form-control" rows="5" required></textarea>
                        <div class="invalid-feedback">Pesan tidak boleh kosong</div>
                    </div>
                    <button class="btn btn-brand px-4">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</main>
<?php include 'footer.php'; ?>