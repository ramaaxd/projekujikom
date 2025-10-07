<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
require '../db.php';

// Hapus data siswa
if (isset($_GET['hapus'])) {
    $NIS = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM siswa WHERE NIS = ?");
    $stmt->bind_param("s", $NIS);
    $stmt->execute();
    $stmt->close();
    $_SESSION['success'] = "Data siswa dihapus.";
    header("Location: siswa.php");
    exit;
}

// Tambah data siswa
if (isset($_POST['tambah'])) {
    $NIS = trim($_POST['NIS']);
    $nama = trim($_POST['nama']);
    $kelas = trim($_POST['kelas']);

    $stmt = $conn->prepare("INSERT INTO siswa (NIS, nama, kelas) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $NIS, $nama, $kelas);
    if (!$stmt->execute()) {
        $_SESSION['error'] = "Tambah gagal: " . $stmt->error;
    } else {
        $_SESSION['success'] = "Siswa berhasil ditambahkan.";
    }
    $stmt->close();

    header("Location: siswa.php");
    exit;
}

// Edit data siswa
if (isset($_POST['edit'])) {
    $nis_baru = isset($_POST['NIS']) ? trim($_POST['NIS']) : '';
    $nis_lama = isset($_POST['nis_lama']) ? trim($_POST['nis_lama']) : '';
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $kelas = isset($_POST['kelas']) ? trim($_POST['kelas']) : '';

    if ($nis_baru === '' || $nis_lama === '' || $nama === '' || $kelas === '') {
        $_SESSION['error'] = "Semua field harus diisi.";
        header("Location: siswa.php");
        exit;
    }

    $stmt = $conn->prepare("UPDATE siswa SET NIS = ?, nama = ?, kelas = ? WHERE NIS = ?");
    if ($stmt === false) {
        $_SESSION['error'] = "Prepare failed: " . $conn->error;
        header("Location: siswa.php");
        exit;
    }

    $stmt->bind_param("ssss", $nis_baru, $nama, $kelas, $nis_lama);
    if (!$stmt->execute()) {
        $_SESSION['error'] = "Update gagal: " . $stmt->error;
    } else {
        $_SESSION['success'] = "Data siswa berhasil diperbarui.";
    }

    $stmt->close();
    header("Location: siswa.php");
    exit;
}

// Search siswa
$keyword = isset($_GET['cari']) ? $conn->real_escape_string($_GET['cari']) : '';
if ($keyword !== '') {
    $sql = "SELECT * FROM siswa 
            WHERE NIS LIKE '%$keyword%' OR nama LIKE '%$keyword%' 
            ORDER BY nama ASC";
    $result = $conn->query($sql);
} else {
    $result = $conn->query("SELECT * FROM siswa ORDER BY nama ASC");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
    <title>Data Siswa - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background: #343a40;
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
                background: #343a40;
                z-index: 1050;
                transition: all 0.3s ease;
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
                font-size: 14px;
                white-space: nowrap;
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


            .sidebar h3 {
                font-size: 1.1rem;
            }

            .sidebar a {
                padding: 8px 12px;
                font-size: 14px;
            }


            form.d-flex {
                flex-direction: column;
            }

            form.d-flex input {
                margin-bottom: 10px;
                width: 100%;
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

            <!-- Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 p-4">
                <button class="sidebar-toggle d-lg-none" onclick="toggleSidebar()">☰ Menu</button>
                <h2>Data Siswa</h2>

                <!-- flash messages -->
                <?php if (!empty($_SESSION['success'])): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['success']) ?></div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                <?php if (!empty($_SESSION['error'])): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <button class="btn btn-primary my-3" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah
                    Siswa</button>

                <!-- Search Box -->
                <form method="get" class="d-flex mb-3">
                    <input type="text" name="cari" class="form-control me-2 search-box" placeholder="Cari NIS atau Nama"
                        value="<?= htmlspecialchars($keyword) ?>">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>

                <div class="card shadow-sm p-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $i = 0;
                                if ($result && $result->num_rows > 0):
                                    while ($row = $result->fetch_assoc()):
                                        $i++;
                                        $modalId = 'editModal-' . $i;
                                        ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['NIS']) ?></td>
                                            <td><?= htmlspecialchars($row['nama']) ?></td>
                                            <td><?= htmlspecialchars($row['kelas']) ?></td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#<?= $modalId ?>">✏ Edit</button>
                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#hapusModal"
                                                    data-id="<?= htmlspecialchars($row['NIS']) ?>">🗑 Hapus</button>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="<?= $modalId ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="post" class="needs-validation" novalidate>
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Siswa</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label>NIS</label>
                                                                <input type="text" name="NIS" class="form-control"
                                                                    value="<?= htmlspecialchars($row['NIS']) ?>" required>
                                                                <input type="hidden" name="nis_lama"
                                                                    value="<?= htmlspecialchars($row['NIS']) ?>">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Nama</label>
                                                                <input type="text" name="nama" class="form-control" required
                                                                    value="<?= htmlspecialchars($row['nama']) ?>">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Kelas</label>
                                                                <input type="text" name="kelas" class="form-control" required
                                                                    value="<?= htmlspecialchars($row['kelas']) ?>">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" name="edit"
                                                                class="btn btn-success">Simpan</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <?php
                                    endwhile;
                                else:
                                    ?>
                                    <tr>
                                        <td colspan="4" class="text-center">Data tidak ditemukan</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post" class="needs-validation" novalidate>
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Siswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">NIS</label><input type="text" name="NIS"
                                class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="nama"
                                class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">Kelas</label><input type="text" name="kelas"
                                class="form-control" required></div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="hapusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak bisa dibatalkan.</p>
                </div>
                <div class="modal-footer">
                    <a id="btnHapus" href="#" class="btn btn-danger">Ya, Hapus</a>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var hapusModal = document.getElementById('hapusModal');
            hapusModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var id = button.getAttribute('data-id');
                var btnHapus = document.getElementById('btnHapus');
                btnHapus.href = "siswa.php?hapus=" + encodeURIComponent(id);
            });
        });
    </script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>

</body>

</html>