<?php include 'header.php'; ?>

<header class="hero">
    <div class="hero-overlay"></div>
    <div class="content text-center">
        <h1 class="display-4 fw-bold text-white">SMK MERAH PUTIH</h1>
        <p class="lead text-white">Sekolah Maju, Berkualitas</p>
        <a href="#berita" class="btn btn-hero px-4 py-2 mt-3">Lihat Selengkapnya</a>
    </div>
</header>

<main class="container">

    <!-- STATISTIK -->
    <section id="statistik" class="py-5">
        <div class="row g-4 justify-content-center text-center">
            <?php
            require 'db.php';
            $jumlahGuru = $conn->query("SELECT COUNT(*) AS jml FROM guru")->fetch_assoc()['jml'];
            $jumlahSiswa = $conn->query("SELECT COUNT(*) AS jml FROM siswa")->fetch_assoc()['jml'];
            $jumlahUser = $conn->query("SELECT COUNT(*) AS jml FROM user")->fetch_assoc()['jml'];
            ?>
            <!-- GURU -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h3 class="fw-bold text-primary"><?= $jumlahGuru ?></h3>
                        <p class="text-secondary mb-1">Jumlah Guru</p>
                        <a href="data-guru.php" class="btn btn-sm btn-outline-primary">Selengkapnya</a>
                    </div>
                </div>
            </div>

            <!-- SISWA -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h3 class="fw-bold text-success"><?= $jumlahSiswa ?></h3>
                        <p class="text-secondary mb-1">Jumlah Siswa</p>
                        <a href="data-siswa.php" class="btn btn-sm btn-outline-success">Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Jurusan -->
    <section class="jurusan-section">
        <h2>Jurusan Kami</h2>
        <p class="jurusan-desc">SMK Contoh Maju memiliki beberapa jurusan unggulan yang siap mencetak generasi
            berprestasi dan siap kerja.</p>
        <div class="jurusan-container">
            <div class="jurusan-card">
                <img src="https://cdn-icons-png.flaticon.com/512/906/906343.png" alt="Logo PPLG">
                <h3>PPLG (Pengembangan Perangkat Lunak dan Gim)</h3>
                <p>Belajar membuat aplikasi, website, serta gim menggunakan bahasa pemrograman modern dan kreatif.</p>
            </div>
            <div class="jurusan-card">
                <img src="https://tse3.mm.bing.net/th/id/OIP.yqs2J1w0UXbzCp-Zj_2zOAHaGS?pid=Api&P=0&h=180"
                    alt="Logo TBSM">
                <h3>TBSM (Teknik dan Bisnis Sepeda Motor)</h3>
                <p>Mempelajari perawatan, perbaikan, dan teknologi sepeda motor serta bisnis otomotif profesional.</p>
            </div>
            <div class="jurusan-card">
                <img src="https://1.bp.blogspot.com/-STQRvQZd3O8/T4vVi6pI1bI/AAAAAAAAAAw/QAp2P2FG0Nc/s1600/Logo+Mesin.png"
                    alt="Logo TKRO">
                <h3>TKRO (Teknik Kendaraan Ringan Otomotif)</h3>
                <p>Fokus pada sistem kendaraan ringan, teknik perbaikan mesin, dan kelistrikan mobil modern.</p>
            </div>
        </div>
        <div class="lihat-selengkapnya">
            <a href="profil.php#jurusan" class="btn-selengkapnya">Lihat Selengkapnya</a>
        </div>
    </section>
    <!-- BERITA KEGIATAN -->
    <section id="berita" class="py-5">
        <h2 class="section-title">Berita Kegiatan</h2>
        <p class="section-desc">Informasi terbaru seputar kegiatan dan prestasi siswa SMK Merah Putih.</p>
        <div class="row g-4">
            <?php
            $berita = [
                [
                    'judul' => 'Judul Kegiatan 1',
                    'gambar' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcThTj184o2Zmcj4o0I-Gg7eHOxvZKoTVSR8tQ&s',
                    'isi' => 'Ini adalah isi lengkap dari Kegiatan 1. Kegiatan ini diikuti oleh seluruh siswa dan guru.'
                ],
                [
                    'judul' => 'Judul Kegiatan 2',
                    'gambar' => 'https://asset-2.tribunnews.com/tribunnews/foto/bank/images/koramil-pondok-gede-bentuk-disiplin-siswa-siswi-baru_20180723_115059.jpg',
                    'isi' => 'Ini adalah isi lengkap dari Kegiatan 2. Kegiatan ini bertujuan untuk meningkatkan kedisiplinan siswa.'
                ],
                [
                    'judul' => 'Judul Kegiatan 3',
                    'gambar' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTnPoZAhp-q5lRKn8HhzEkTxwrOceFW9gtPLw&s',
                    'isi' => 'Ini adalah isi lengkap dari Kegiatan 3. Kegiatan ini menampilkan prestasi siswa di bidang olahraga.'
                ],
            ];
            ?>
            <?php foreach ($berita as $i => $b): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?= $b['gambar'] ?>" class="card-img-top" alt="Berita">
                        <div class="card-body">
                            <h5 class="card-title"><?= $b['judul'] ?></h5>
                            <p class="card-text small text-secondary">
                                Klik tombol "Baca" untuk melihat detail berita.
                            </p>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#modalBerita<?= $i ?>">
                                Baca
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="modalBerita<?= $i ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title"><?= $b['judul'] ?></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <img src="<?= $b['gambar'] ?>" class="img-fluid mb-3" alt="Berita">
                                <p><?= $b['isi'] ?></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>


    <!-- GALERI FOTO -->
    <section id="galeri" class="py-5">
        <h2 class="section-title">Galeri Foto</h2>
        <p class="section-desc">Potret kegiatan sekolah kami.</p>

        <div id="carouselGaleri" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000"
            data-bs-pause="false">
            <div class="carousel-inner">
                <?php
                $gals = [
                    'https://mediabudayaindonesia.com/media/news-l-cbe0e47d-8acb-419f-8aa0-a1f0c23dee3f.jpeg',
                    'https://asset-2.tribunnews.com/tribunnews/foto/bank/images/koramil-pondok-gede-bentuk-disiplin-siswa-siswi-baru_20180723_115059.jpg',
                    'https://i0.wp.com/mercusuar.ac.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-07-at-15.30.47.jpeg?resize=1200%2C900&ssl=1.jpg',
                    'https://mercusuar.ac.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-07-at-15.11.43.jpeg'
                ];
                foreach ($gals as $i => $g) {
                    $active = $i === 0 ? ' active' : '';
                    echo '<div class="carousel-item' . $active . '">';
                    echo '<img src="' . $g . '" class="d-block w-100" alt="Galeri">';
                    echo '</div>';
                }
                ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselGaleri" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselGaleri" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>

<!-- Hubungkan CSS -->
<link rel="stylesheet" href="style.css">

<!-- JS HERO -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // HERO SLIDESHOW
        const heroEl = document.querySelector('.hero');
        const heroImages = [
            'https://mediabudayaindonesia.com/media/news-l-cbe0e47d-8acb-419f-8aa0-a1f0c23dee3f.jpeg',
            'https://asset-2.tribunnews.com/tribunnews/foto/bank/images/koramil-pondok-gede-bentuk-disiplin-siswa-siswi-baru_20180723_115059.jpg',
            'https://i0.wp.com/mercusuar.ac.id/wp-content/uploads/2024/02/WhatsApp-Image-2024-02-07-at-15.30.47.jpeg?resize=1200%2C900&ssl=1.jpg'
        ];

        const bgA = document.createElement('div');
        const bgB = document.createElement('div');
        bgA.className = 'hero-bg active';
        bgB.className = 'hero-bg';
        bgA.style.backgroundImage = `url('${heroImages[0]}')`;
        bgB.style.backgroundImage = `url('${heroImages[1]}')`;
        heroEl.insertBefore(bgA, heroEl.firstChild);
        heroEl.insertBefore(bgB, heroEl.firstChild);

        let current = 0;
        function nextHero() {
            const next = (current + 1) % heroImages.length;
            const active = heroEl.querySelector('.hero-bg.active');
            const inactive = [...heroEl.querySelectorAll('.hero-bg')].find(bg => !bg.classList.contains('active'));
            inactive.style.backgroundImage = `url('${heroImages[next]}')`;
            inactive.classList.add('active');
            active.classList.remove('active');
            current = next;
        }
        if (heroImages.length > 1) setInterval(nextHero, 4000);

        // BOOTSTRAP 
        try {
            const carouselEl = document.getElementById('carouselGaleri');
            if (carouselEl) {
                const bsCarousel = bootstrap.Carousel.getInstance(carouselEl) || new bootstrap.Carousel(carouselEl, {
                    interval: 3000,
                    ride: 'carousel',
                    pause: false,
                    wrap: true
                });
                bsCarousel.cycle();
            }
        } catch (err) {
            console.warn('Bootstrap Carousel init failed:', err);
        }
    });
</script>