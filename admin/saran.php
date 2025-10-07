<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
require '../db.php';

// Hapus saran
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $conn->query("DELETE FROM saran WHERE id='$id'");
    header("Location: saran.php");
    exit;
}

// Search
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
if ($cari != '') {
    $result = $conn->query("SELECT * FROM saran 
        WHERE nama LIKE '%$cari%' OR email LIKE '%$cari%' OR pesan LIKE '%$cari%' 
        ORDER BY created_at DESC");
} else {
    $result = $conn->query("SELECT * FROM saran ORDER BY created_at DESC");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
    <title>Data Saran - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .pesan {
            max-width: 350px;
            white-space: pre-wrap;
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


            .table-responsive {
                overflow-x: auto;
            }

            table th,
            table td {
                white-space: nowrap;
                font-size: 14px;
            }


            .card {
                padding: 10px;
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

            input.form-control {
                font-size: 14px;
            }


            .sidebar h3 {
                font-size: 1.1rem;
            }

            .sidebar a {
                font-size: 14px;
                padding: 8px 12px;
            }


            form.d-flex {
                flex-direction: column;
            }

            form.d-flex input {
                margin-bottom: 10px;
                width: 100%;
            }


            .pesan {
                max-width: 100%;
            }
        }
    </style>
</head>

<body class="bg-light">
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

            <!-- Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 p-4">
                <button class="sidebar-toggle d-lg-none" onclick="toggleSidebar()">☰ Menu</button>
                <h2>Data Saran</h2>

                <!-- Search Box -->
                <form method="get" class="d-flex mb-3">
                    <input type="text" name="cari" class="form-control me-2 search-box"
                        placeholder="Cari nama/email/pesan..." value="<?= htmlspecialchars($cari) ?>">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>

                <div class="card shadow-sm p-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Pesan</th>
                                    <th>Dikirim</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><?= htmlspecialchars($row['nama']) ?></td>
                                            <td><?= htmlspecialchars($row['email']) ?></td>
                                            <td class="pesan"><?= nl2br(htmlspecialchars($row['pesan'])) ?></td>
                                            <td><?= date('d-m-Y H:i', strtotime($row['created_at'])) ?></td>
                                            <td class="text-center">
                                                <!-- Tombol hapus pakai modal -->
                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#hapusModal" data-id="<?= $row['id'] ?>">🗑 Hapus</button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data saran.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="hapusModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus saran ini? Tindakan ini tidak bisa dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <a id="btnHapus" href="#" class="btn btn-danger">Ya, Hapus</a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var hapusModal = document.getElementById('hapusModal');
            hapusModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var id = button.getAttribute('data-id');
                var btnHapus = document.getElementById('btnHapus');
                btnHapus.href = "saran.php?hapus=" + id;
            });
        });
    </script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>