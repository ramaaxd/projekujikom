<?php include 'header.php'; ?>

<!-- Hero kecil -->
<section class="hero-small">
    <div class="container text-center">
        <h1 class="display-5 fw-bold">Ekstrakurikuler</h1>
        <p class="lead">Pengembangan minat dan bakat siswa melalui berbagai kegiatan.</p>
    </div>
</section>

<main class="container py-5">
    <h2 class="section-title">Daftar Ekstrakurikuler</h2>
    <p class="section-desc">Berbagai kegiatan untuk membentuk karakter, kreativitas, dan prestasi siswa.</p>

    <div class="row g-4">
        <?php
        $eks = [
            [
                'PMR',
                'https://i.pinimg.com/originals/d1/e2/c4/d1e2c44d3f966065b07339d40a910436.png',
                'Palang Merah Remaja (PMR) adalah ekstrakurikuler yang bergerak di bidang kesehatan, kemanusiaan, dan kepedulian sosial. Kegiatan meliputi pelatihan pertolongan pertama, donor darah, hingga simulasi tanggap darurat. Anggota PMR dibina untuk memiliki jiwa empati, kepedulian, serta kemampuan dasar medis.'
            ],
            [
                'PKS',
                'https://i0.wp.com/smk1karangdadap.sch.id/wp-content/uploads/2022/10/pks.jpg?fit=600%2C450&ssl=1',
                'Patroli Keamanan Sekolah (PKS) berfokus pada kedisiplinan, tata tertib, dan ketertiban lalu lintas di lingkungan sekolah. Anggota PKS dibina menjadi siswa yang disiplin, tegas, dan mampu menjadi teladan bagi teman-temannya.'
            ],
            [
                'PASKIBRA',
                'https://cdngnfi2.sgp1.cdn.digitaloceanspaces.com/gnfi/uploads/images/2023/08/0509462023-logo-paskibraka.png',
                'Paskibra adalah ekstrakurikuler yang melatih baris-berbaris, kepemimpinan, serta membentuk karakter disiplin. Anggotanya kerap tampil di upacara bendera dan menjadi perwakilan sekolah dalam berbagai lomba.'
            ],
            [
                'PRAMUKA',
                'https://mtsn1polman.sch.id/wp-content/uploads/2020/12/Logo-Gerakan-Pramuka-1.png',
                'Pramuka menjadi wadah pembentukan karakter siswa dengan kegiatan alam, penjelajahan, tali-temali, hingga kegiatan perkemahan. Pramuka menumbuhkan jiwa kepemimpinan, kerja sama, dan rasa cinta tanah air.'
            ],
            [
                'PENCAK SILAT',
                'https://smkn1brebes.sch.id/wp-content/uploads/2021/04/Logo-Inseba.png',
                'Ekstrakurikuler pencak silat melatih seni bela diri tradisional Indonesia. Selain melatih fisik, juga menanamkan disiplin, keberanian, serta menjaga warisan budaya bangsa.'
            ],
            [
                'ENGLISH CLUB',
                'https://sman2slawi.sch.id/storage/2023/11/Logo-EnglishClub2.png',
                'English Club menjadi sarana bagi siswa yang ingin meningkatkan kemampuan berbahasa Inggris. Kegiatan meliputi public speaking, debate, storytelling, dan lomba bahasa.'
            ],
            [
                'PECINTA ALAM',
                'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTg7mqx6JQ0pU1LimL_mzGW9MkqRCLahcpgRg&s',
                'Ekskul pecinta alam mengajarkan siswa tentang lingkungan, pendakian, konservasi, dan survival. Anggota diajak untuk mencintai dan menjaga kelestarian alam.'
            ],
            [
                'BADMINTON',
                'https://smkn1brebes.sch.id/wp-content/uploads/2025/04/logo-badminton-skansa.png',
                'Ekstrakurikuler badminton melatih keterampilan olahraga bulu tangkis, baik untuk kesehatan maupun persiapan mengikuti kejuaraan.'
            ],
            [
                'FUTSAL',
                'https://www.shutterstock.com/image-vector/emblem-logo-vector-showcases-soccer-260nw-2444516959.jpg',
                'Ekskul futsal menjadi wadah bagi siswa yang hobi sepak bola. Melatih teknik bermain, kerja sama tim, serta sportifitas melalui latihan rutin dan turnamen.'
            ],
        ];

        foreach ($eks as $i => $e): ?>
            <div class="col-md-4">
                <div class="card ekskul-card h-100 border-0 shadow-sm">
                    <div class="card-img-wrapper">
                        <img src="<?php echo $e[1]; ?>" class="card-img-top" alt="<?php echo $e[0]; ?>">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $e[0]; ?></h5>
                        <p class="card-text small text-secondary">
                            <?php echo substr($e[2], 0, 80); ?>...
                        </p>
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#modalEkskul<?php echo $i; ?>">Detail</button>
                    </div>
                </div>
            </div>

            <!-- Modal Detail Ekskul -->
            <div class="modal fade" id="modalEkskul<?php echo $i; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content shadow-lg">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title fw-bold"><?php echo $e[0]; ?></h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row align-items-center">
                                <!-- Foto -->
                                <div class="col-md-5 mb-3 mb-md-0 text-center">
                                    <img src="<?php echo $e[1]; ?>" class="img-fluid rounded shadow-sm"
                                        alt="<?php echo $e[0]; ?>">
                                </div>
                                <!-- Deskripsi -->
                                <div class="col-md-7">
                                    <p class="text-secondary" style="text-align: justify; line-height: 1.7;">
                                        <?php echo $e[2]; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include 'footer.php'; ?>

<!-- Tambahan CSS -->
<style>
    .modal-content {
        border-radius: 15px;
        overflow: hidden;
    }

    .modal-body img {
        max-height: 250px;
        object-fit: contain;
    }

    .modal-body p {
        font-size: 15px;
    }

    .modal-header {
        background-color: #dc3545;
        /* merah */
        color: #fff;
        /* teks putih */
        border-bottom: none;
    }

    .modal-header .modal-title {
        color: #fff;
        /* judul putih */
    }

    .modal-footer {
        border-top: none;
    }
</style>