<?php
include 'header.php';

// komeksi e database
require 'db.php';

// ambil data guru
$guru = $conn->query("SELECT * FROM guru ORDER BY nama ASC");

// AMBIL DATA SISWA
$siswa = $conn->query("SELECT * FROM siswa ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile sekolah - Merah Putih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>

<body class="bg-light">

    <!-- Konten -->
    <div class="container my-5">
        <h2 class="mb-4 text-center">Profile Sekolah</h2>

        <!-- Data Profile -->
        <div class="card shadow-sm p-4 mb-5">
            <table class="table table-bordered">
                <tr>
                    <th>Nama Sekolah</th>
                    <td>SMK Merah Putih</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>Jl. Pendidikan No. 123, Jakarta</td>
                </tr>
                <tr>
                    <th>Akreditasi</th>
                    <td>A</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>info@smkmerahputih.sch.id</td>
                </tr>
                <tr>
                    <th>No. Telp</th>
                    <td>(021) 12345678</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Visi & Misi -->
    <div class="container my-5">
        <h3 class="section-title">Visi & Misi</h3>
        <div class="visi-misi">
            <!-- Visi -->
            <div class="card p-4">
                <h5>Visi</h5>
                <p>
                    “Menjadi sekolah kejuruan yang unggul, berkarakter, dan mampu bersaing di tingkat nasional maupun
                    internasional.”
                </p>
            </div>
            <!-- Misi -->
            <div class="card p-4">
                <h5>Misi</h5>
                <ul>
                    <li>Meningkatkan kualitas pembelajaran berbasis teknologi.</li>
                    <li>Membentuk siswa yang disiplin, jujur, dan bertanggung jawab.</li>
                    <li>Menghasilkan lulusan yang siap kerja dan berdaya saing tinggi.</li>
                    <li>Menjalin kerjasama dengan dunia industri dan perguruan tinggi.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Daftar Jurusan -->
    <div class="container my-5" id="jurusan">
        <h3 class="section-title text-center mb-4">Daftar Jurusan</h3>
        <div class="row justify-content-center g-4">

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3">
                    <img src="https://cdn-icons-png.flaticon.com/512/906/906343.png" alt="PPLG"
                        class="card-img-top mx-auto" style="width:120px; height:120px; object-fit:contain;">
                    <div class="card-body">
                        <h5 class="card-title text-primary">PPLG (Pengembangan Perangkat Lunak & Gim)</h5>
                        <p class="card-text">Fokus pada pembuatan aplikasi, website, dan gim interaktif menggunakan
                            teknologi modern.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3">
                    <img src="https://tse3.mm.bing.net/th/id/OIP.yqs2J1w0UXbzCp-Zj_2zOAHaGS?pid=Api&P=0&h=180"
                        alt="TBSM" class="card-img-top mx-auto" style="width:120px; height:120px; object-fit:contain;">
                    <div class="card-body">
                        <h5 class="card-title text-primary">TBSM (Teknik Bisnis Sepeda Motor)</h5>
                        <p class="card-text">Mempelajari teknologi, perawatan, dan bisnis sepeda motor modern, termasuk
                            sistem injeksi.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3">
                    <img src="https://1.bp.blogspot.com/-STQRvQZd3O8/T4vVi6pI1bI/AAAAAAAAAAw/QAp2P2FG0Nc/s1600/Logo+Mesin.png"
                        alt="TKRO" class="card-img-top mx-auto" style="width:120px; height:120px; object-fit:contain;">
                    <div class="card-body">
                        <h5 class="card-title text-primary">TKRO (Teknik Kendaraan Ringan Otomotif)</h5>
                        <p class="card-text">Mempelajari sistem mesin, kelistrikan, dan perawatan kendaraan roda empat.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3">
                    <img src="https://cdn-icons-png.flaticon.com/512/1006/1006363.png" alt="TJKT"
                        class="card-img-top mx-auto" style="width:120px; height:120px; object-fit:contain;">
                    <div class="card-body">
                        <h5 class="card-title text-primary">TJKT (Teknik Jaringan Komputer & Telekomunikasi)</h5>
                        <p class="card-text">Berfokus pada instalasi, konfigurasi, dan manajemen jaringan komputer serta
                            internet.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3">
                    <img src="https://cdn-icons-png.flaticon.com/512/3069/3069186.png" alt="DKV"
                        class="card-img-top mx-auto" style="width:120px; height:120px; object-fit:contain;">
                    <div class="card-body">
                        <h5 class="card-title text-primary">DKV (Desain Komunikasi Visual)</h5>
                        <p class="card-text">Mempelajari desain grafis, animasi, dan visual branding untuk dunia
                            industri kreatif.</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3">
                    <img src="https://png.pngtree.com/template/20190316/ourmid/pngtree-accounting-logo-image_80370.jpg"
                        alt="AKL" class="card-img-top mx-auto" style="width:120px; height:120px; object-fit:contain;">
                    <div class="card-body">
                        <h5 class="card-title text-primary">AKL (Akuntansi & Keuangan Lembaga)</h5>
                        <p class="card-text">Fokus pada pembukuan, laporan keuangan, dan pengelolaan keuangan lembaga
                            atau perusahaan.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- KELAS INDUSTRI -->
    <div class="container my-5" id="kelas-industri">
        <div class="text-center mb-4">
            <h3 class="section-title text-center mb-4">Kelas Industri SMK Merah Putih</h3>
            <img src="https://www.sekolahan.id/web/image/5234-606d8c9b/1.png" alt="Logo Kelas Industri" class="mb-3"
                style="width:120px; height:auto;">
            <p class="text-muted">Program unggulan kerja sama antara sekolah dengan dunia industri dan dunia kerja
                (DUDIKA).</p>
        </div>

        <!-- Tentang Kelas Industri -->
        <div class="card shadow-sm p-4 mb-5">
            <h4 class="text-secondary">Tentang Program</h4>
            <p>
                Kelas Industri di SMK Negeri 1 Maja merupakan hasil kolaborasi strategis antara sekolah dan dunia
                industri untuk
                menciptakan lingkungan belajar yang menyerupai dunia kerja sesungguhnya. Program ini menggabungkan
                pembelajaran teori dan praktik langsung
                dengan standar kompetensi industri.
            </p>
            <ul>
                <li>Pembelajaran langsung dengan perangkat dan standar industri.</li>
                <li>Sertifikasi kompetensi sesuai bidang keahlian.</li>
                <li>Magang dan pelatihan di perusahaan mitra.</li>
                <li>Peluang rekrutmen langsung oleh dunia industri.</li>
            </ul>
        </div>

        <!-- Mitra Industri -->
        <h3 class="text-center mb-4">Mitra Kelas Industri</h3>
        <div class="row g-4">

            <!-- Telkom -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3 border-0 border-top border-4 border-primary">
                    <img src="https://seeklogo.com/images/T/telkom-indonesia-logo-65ADA96D0A-seeklogo.com.png"
                        alt="Telkom Indonesia" class="mx-auto my-2"
                        style="width:120px; height:120px; object-fit:contain;">
                    <h5 class="text-primary mt-3">Telkom Indonesia</h5>
                    <p class="small">
                        Fokus pada penguasaan jaringan fiber optic, perangkat komunikasi, dan sistem telekomunikasi
                        digital.
                    </p>
                    <ul class="text-start small">
                        <li>Jurusan: TJKT (Teknik Jaringan Komputer & Telekomunikasi)</li>
                        <li>Pelatihan teknisi jaringan profesional</li>
                        <li>Praktik langsung di lapangan</li>
                    </ul>
                </div>
            </div>

            <!-- Astra Honda -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3 border-0 border-top border-4 border-danger">
                    <img src="https://images.seeklogo.com/logo-png/55/1/astra-honda-motor-logo-png_seeklogo-551919.png"
                        alt="Astra Honda Motor" class="mx-auto my-2"
                        style="width:120px; height:120px; object-fit:contain;">
                    <h5 class="text-danger mt-3">Astra Honda Motor</h5>
                    <p class="small">
                        Menyiapkan siswa dalam bidang otomotif modern dengan standar bengkel AHASS resmi.
                    </p>
                    <ul class="text-start small">
                        <li>Jurusan: TBSM (Teknik Bisnis Sepeda Motor)</li>
                        <li>Magang di bengkel resmi Honda</li>
                        <li>Pelatihan sistem injeksi modern</li>
                    </ul>
                </div>
            </div>

            <!-- Toyota -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3 border-0 border-top border-4 border-secondary">
                    <img src="http://www.car-brand-names.com/wp-content/uploads/2015/07/Toyota-emblem-3.jpg"
                        alt="Toyota" class="mx-auto my-2" style="width:120px; height:120px; object-fit:contain;">
                    <h5 class="text-secondary mt-3">Toyota Indonesia</h5>
                    <p class="small">
                        Program otomotif roda empat dengan pelatihan sistem perawatan dan perakitan mesin modern.
                    </p>
                    <ul class="text-start small">
                        <li>Jurusan: TKRO (Teknik Kendaraan Ringan Otomotif)</li>
                        <li>Pelatihan diagnosa mesin</li>
                        <li>Standar Toyota Service Management</li>
                    </ul>
                </div>
            </div>

            <!-- BSI -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3 border-0 border-top border-4 border-success">
                    <img src="https://1.bp.blogspot.com/-uBcG0Wx6QVE/YBvz5jBBq9I/AAAAAAAAH4c/w0boQaSfo3IMLc7RBEGIRObQP4eUSKQ_QCLcBGAsYHQ/s1682/logo-bsi.png"
                        alt="BSI" class="mx-auto my-2" style="width:120px; height:120px; object-fit:contain;">
                    <h5 class="text-success mt-3">Bank Syariah Indonesia</h5>
                    <p class="small">
                        Mempelajari sistem perbankan syariah dan keuangan digital modern.
                    </p>
                    <ul class="text-start small">
                        <li>Jurusan: AKL (Akuntansi & Keuangan Lembaga)</li>
                        <li>Pelatihan akuntansi lembaga keuangan</li>
                        <li>Sertifikasi kompetensi finansial</li>
                    </ul>
                </div>
            </div>

            <!-- Startup IT -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3 border-0 border-top border-4 border-info">
                    <img src="https://cdn-icons-png.flaticon.com/512/906/906343.png" alt="PPLG" class="mx-auto my-2"
                        style="width:120px; height:120px; object-fit:contain;">
                    <h5 class="text-info mt-3">Startup Digital Partner</h5>
                    <p class="small">
                        Kolaborasi dengan startup lokal di bidang pengembangan aplikasi dan website modern.
                    </p>
                    <ul class="text-start small">
                        <li>Jurusan: PPLG (Pengembangan Perangkat Lunak & Gim)</li>
                        <li>Pelatihan pengembangan web & UI/UX</li>
                        <li>Proyek nyata bersama tim industri</li>
                    </ul>
                </div>
            </div>

            <!-- DKV -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm text-center p-3 border-0 border-top border-4 border-warning">
                    <img src="https://cdn-icons-png.flaticon.com/512/3069/3069186.png" alt="DKV" class="mx-auto my-2"
                        style="width:120px; height:120px; object-fit:contain;">
                    <h5 class="text-warning mt-3">Industri Kreatif & Desain</h5>
                    <p class="small">
                        Kerja sama dengan studio desain dan percetakan digital untuk melatih kemampuan visual branding
                        siswa.
                    </p>
                    <ul class="text-start small">
                        <li>Jurusan: DKV (Desain Komunikasi Visual)</li>
                        <li>Proyek branding dan animasi</li>
                        <li>Penggunaan software profesional (Adobe, Figma)</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Tujuan dan Manfaat -->
        <div class="card shadow-sm p-4 my-5">
            <h4 class="text-secondary">Tujuan dan Manfaat Kelas Industri</h4>
            <p>Kelas Industri hadir untuk memperkuat hubungan antara dunia pendidikan dengan dunia usaha dan industri
                (DUDI):</p>
            <div class="row">
                <div class="col-md-6">
                    <ul>
                        <li>Menyiapkan siswa agar siap bekerja sesuai kebutuhan industri.</li>
                        <li>Meningkatkan keterampilan teknis dan soft skill peserta didik.</li>
                        <li>Menjalin kemitraan berkelanjutan dengan perusahaan.</li>
                        <li>Mendukung program pemerintah “Link and Match”.</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <ul>
                        <li>Meningkatkan mutu lulusan SMK.</li>
                        <li>Memberikan kesempatan magang dan sertifikasi resmi.</li>
                        <li>Memberikan pengalaman dunia kerja nyata di usia sekolah.</li>
                        <li>Menumbuhkan semangat kewirausahaan di bidang industri.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Dokumentasi -->
        <div class="my-5 text-center">
            <h4 class="mb-4">Dokumentasi Kegiatan Kelas Industri</h4>
            <div class="row g-3">
                <div class="col-md-4">
                    <img src="https://cabdindikwil1.com/wp-content/uploads/2024/04/Foto-Dokumentasi.jpg"
                        class="img-fluid rounded shadow-sm" alt="Dokumentasi 1">
                </div>
                <div class="col-md-4">
                    <img src="https://rbasset.s3.ap-southeast-1.amazonaws.com/2022/09/SMKN-11-Kota-Bekasi-640x360.jpg"
                        class="img-fluid rounded shadow-sm" alt="Dokumentasi 2">
                </div>
                <div class="col-md-4">
                    <img src="https://akademikombas.co.id/wp-content/uploads/2022/06/kelas-industri.jpg"
                        class="img-fluid rounded shadow-sm" alt="Dokumentasi 3">
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Guru -->
    <h3 class="section-title">Daftar Guru</h3>
    <div class="card shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-striped table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $guru->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['NIP'] ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['jabatan'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Daftar Siswa -->
    <h3 class="section-title">Daftar Siswa</h3>
    <div class="card shadow-sm p-4">
        <div class="table-responsive">
            <table class="table table-striped table-bordered text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $siswa->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['NIS'] ?></td>
                            <td><?= $row['nama'] ?></td>
                            <td><?= $row['kelas'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!--footer-->
    <?php include 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe"
        crossorigin="anonymous"></script>
</body>

</html>