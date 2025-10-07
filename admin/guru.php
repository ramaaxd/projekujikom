<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
require '../db.php';

// Hapus data guru (prepared)
if (isset($_GET['hapus'])) {
    $NIP = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM guru WHERE NIP = ?");
    $stmt->bind_param("s", $NIP);
    $stmt->execute();
    $stmt->close();
    $_SESSION['success'] = "Data guru dihapus.";
    header("Location: guru.php");
    exit;
}

// Tambah data guru (prepared)
if (isset($_POST['tambah'])) {
    $NIP = trim($_POST['NIP']);
    $nama = trim($_POST['nama']);
    $jabatan = trim($_POST['jabatan']);

    $stmt = $conn->prepare("INSERT INTO guru (NIP, nama, jabatan) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $NIP, $nama, $jabatan);
    if (!$stmt->execute()) {
        $_SESSION['error'] = "Tambah gagal: " . $stmt->error;
    } else {
        $_SESSION['success'] = "Guru berhasil ditambahkan.";
    }
    $stmt->close();

    header("Location: guru.php");
    exit;
}

// Edit data guru (mengizinkan perubahan NIP)
if (isset($_POST['edit'])) {
    $nip_baru = isset($_POST['NIP']) ? trim($_POST['NIP']) : '';
    $nip_lama = isset($_POST['nip_lama']) ? trim($_POST['nip_lama']) : '';
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $jabatan = isset($_POST['jabatan']) ? trim($_POST['jabatan']) : '';

    if ($nip_baru === '' || $nip_lama === '' || $nama === '' || $jabatan === '') {
        $_SESSION['error'] = "Semua field harus diisi.";
        header("Location: guru.php");
        exit;
    }

    $stmt = $conn->prepare("UPDATE guru SET NIP = ?, nama = ?, jabatan = ? WHERE NIP = ?");
    if ($stmt === false) {
        $_SESSION['error'] = "Prepare failed: " . $conn->error;
        header("Location: guru.php");
        exit;
    }

    $stmt->bind_param("ssss", $nip_baru, $nama, $jabatan, $nip_lama);

    if (!$stmt->execute()) {
        $_SESSION['error'] = "Update gagal: " . $stmt->error;
    } else {
        $_SESSION['success'] = "Data guru berhasil diperbarui.";
    }

    $stmt->close();
    header("Location: guru.php");
    exit;
}

// Search guru
$keyword = isset($_GET['cari']) ? $conn->real_escape_string($_GET['cari']) : '';
if ($keyword !== '') {
    $sql = "SELECT * FROM guru 
            WHERE NIP LIKE '%$keyword%' OR nama LIKE '%$keyword%' 
            ORDER BY nama ASC";
    $result = $conn->query($sql);
} else {
    $result = $conn->query("SELECT * FROM guru ORDER BY nama ASC");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
    <title>Data Guru - Admin</title>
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


        @media (max-width: 992px) {


            .sidebar {
                position: fixed;
                left: -250px;
                top: 0;
                width: 250px;
                height: 100%;
                z-index: 1050;
                transition: all 0.3s ease;
            }

            .sidebar.active {
                left: 0;
            }


            .sidebar-toggle {
                background-color: #343a40;
                color: white;
                border: none;
                padding: 8px 15px;
                border-radius: 5px;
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

                <h2>Data Guru</h2>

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
                    Guru</button>

                <!-- Search Box -->
                <form method="get" class="d-flex mb-3">
                    <input type="text" name="cari" class="form-control me-2 search-box" placeholder="Cari NIP atau Nama"
                        value="<?= htmlspecialchars($keyword) ?>">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>

                <div class="card shadow-sm p-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>NIP</th>
                                    <th>Nama</th>
                                    <th>Jabatan</th>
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
                                            <td><?= htmlspecialchars($row['NIP']) ?></td>
                                            <td><?= htmlspecialchars($row['nama']) ?></td>
                                            <td><?= htmlspecialchars($row['jabatan']) ?></td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#<?= $modalId ?>">✏ Edit</button>
                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#hapusModal"
                                                    data-id="<?= htmlspecialchars($row['NIP']) ?>">🗑 Hapus</button>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="<?= $modalId ?>" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="post" class="needs-validation" novalidate>
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Guru</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label>NIP</label>
                                                                <input type="text" name="NIP" class="form-control"
                                                                    value="<?= htmlspecialchars($row['NIP']) ?>" required>
                                                                <input type="hidden" name="nip_lama"
                                                                    value="<?= htmlspecialchars($row['NIP']) ?>">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Nama</label>
                                                                <input type="text" name="nama" class="form-control" required
                                                                    value="<?= htmlspecialchars($row['nama']) ?>">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">Jabatan</label>
                                                                <input type="text" name="jabatan" class="form-control" required
                                                                    value="<?= htmlspecialchars($row['jabatan']) ?>">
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
                        <h5 class="modal-title">Tambah Guru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">NIP</label><input type="text" name="NIP"
                                class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="nama"
                                class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">Jabatan</label><input type="text" name="jabatan"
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
                btnHapus.href = "guru.php?hapus=" + encodeURIComponent(id);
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