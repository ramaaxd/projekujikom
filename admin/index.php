<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
$nama_admin = $_SESSION['admin'];

// KONEKSI DATABASE
require '../db.php';

// AMBIL JUMLAH GURU
$res_guru = $conn->query("SELECT COUNT(*) AS total FROM guru");
$jumlah_guru = $res_guru->fetch_assoc()['total'];

// AMBIL JUMLAH SISWA
$res_siswa = $conn->query("SELECT COUNT(*) AS total FROM siswa");
$jumlah_siswa = $res_siswa->fetch_assoc()['total'];

// AMBIL JUMLAH USER
$res_user = $conn->query("SELECT COUNT(*) AS total FROM user");
$jumlah_user = $res_user->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
    <title>Dashboard Admin - SMK Merah Putih</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            color: white;
        }

        .sidebar a {
            color: #ddd;
            text-decoration: none;
            display: block;
            padding: 10px;
        }

        .sidebar a:hover {
            background: #495057;
            color: #fff;
        }

        .content {
            padding: 20px;
        }

        .card {
            border-radius: 15px;
        }

        .search-box {
            max-width: 300px;
        }


        @media (max-width: 992px) {


            .sidebar {
                position: fixed;
                top: 0;
                left: -250px;
                width: 250px;
                height: 100%;
                z-index: 1050;
            }


            .sidebar.active {
                left: 0;
            }


            .sidebar-toggle {
                display: inline-block;
                background-color: #343a40;
                color: white;
                border: none;
                border-radius: 5px;
                padding: 8px 15px;
                font-size: 16px;
                margin-bottom: 15px;
            }


            main {
                padding-top: 60px;
            }


            .card {
                padding: 15px;
            }
        }

        @media (max-width: 576px) {


            h2 {
                font-size: 1.3rem;
                text-align: center;
            }

            .btn {
                font-size: 14px;
                padding: 6px 10px;
            }


            .sidebar h3 {
                font-size: 1.1rem;
            }

            .sidebar a {
                padding: 8px 12px;
                font-size: 14px;
            }


            .card {
                text-align: center;
            }


            .card h2 {
                font-size: 1.6rem;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar d-md-block">
                <h3 class="p-3">Admin Panel</h3>
                <a href="index.php">Dashboard</a>
                <a href="guru.php">Data Guru</a>
                <a href="siswa.php">Data Siswa</a>
                <a href="user.php">Data User</a>
                <a href="saran.php">Saran</a>
                <a href="logout.php">Logout</a>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 content">
                <button class="sidebar-toggle d-lg-none" onclick="toggleSidebar()">☰ Menu</button>
                <h2 class="mb-4">Selamat Datang, <?= htmlspecialchars($nama_admin) ?></h2>

                <!-- Menu utama -->
                <div class="row g-4">
                    <div class="col-md-4 col-sm-6">
                        <div class="card shadow-sm text-center p-4">
                            <h5 class="card-title">Guru</h5>
                            <p class="card-text">Kelola data guru sekolah.</p>
                            <a href="guru.php" class="btn btn-primary">Kelola Guru</a>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="card shadow-sm text-center p-4">
                            <h5 class="card-title">Siswa</h5>
                            <p class="card-text">Kelola data siswa sekolah.</p>
                            <a href="siswa.php" class="btn btn-primary">Kelola Siswa</a>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <div class="card shadow-sm text-center p-4">
                            <h5 class="card-title">User</h5>
                            <p class="card-text">Kelola akun user admin.</p>
                            <a href="user.php" class="btn btn-primary">Kelola User</a>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Data -->
                <div class="mt-5">
                    <h4>Ringkasan Data</h4>
                    <div class="row mt-3 g-4">
                        <div class="col-md-4 col-sm-6">
                            <div class="card text-bg-primary shadow-sm text-center p-3">
                                <h5>Jumlah Guru</h5>
                                <h2><?= $jumlah_guru ?></h2>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="card text-bg-success shadow-sm text-center p-3">
                                <h5>Jumlah Siswa</h5>
                                <h2><?= $jumlah_siswa ?></h2>
                            </div>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <div class="card text-bg-warning shadow-sm text-center p-3">
                                <h5>Jumlah User</h5>
                                <h2><?= $jumlah_user ?></h2>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>
</body>

</html>