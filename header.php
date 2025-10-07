<?php // header.php ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png"
        href="https://2.bp.blogspot.com/-Cw0FKSQtPcg/TVYWdjnXMfI/AAAAAAAACl4/eAKhIyaTp7Y/s1600/smkmerahputih.gif">
    <title>SMK Merah Putih</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- Bootstrap JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger">
        <div class="container">
            <a href="index.php" class="navbar-brand fw-bold text-white">SMK Merah Putih</a>

            <!-- Tombol toggle muncul di layar kecil -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a href="index.php" class="nav-link text-white">Beranda</a></li>
                    <li class="nav-item"><a href="profil.php" class="nav-link text-white">Profil</a></li>
                    <li class="nav-item"><a href="ekstrakurikuler.php" class="nav-link text-white">Ekstrakurikuler</a>
                    </li>
                    <li class="nav-item"><a href="galeri.php" class="nav-link text-white">Galeri</a></li>
                    <li class="nav-item"><a href="kontak.php" class="nav-link text-white">Kontak</a></li>
                    <li class="nav-item mt-2 mt-lg-0">
                        <a href="admin/login.php" class="btn btn-primary ms-lg-3">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</body>

</html>