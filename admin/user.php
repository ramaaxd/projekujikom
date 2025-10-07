<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
require '../db.php';

// Hapus user (prepared)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM user WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    $_SESSION['success'] = "Data user dihapus.";
    header("Location: user.php");
    exit;
}

// Tambah user (prepared)
if (isset($_POST['tambah'])) {
    $email = trim($_POST['email']);
    $name = trim($_POST['nama_user']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO user (email, password, nama_user) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $password, $name);
    if (!$stmt->execute()) {
        $_SESSION['error'] = "Tambah gagal: " . $stmt->error;
    } else {
        $_SESSION['success'] = "User berhasil ditambahkan.";
    }
    $stmt->close();

    header("Location: user.php");
    exit;
}

// Edit user (prepared)
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $email = trim($_POST['email']);
    $name = trim($_POST['nama_user']);

    $stmt = $conn->prepare("UPDATE user SET email = ?, nama_user = ? WHERE id = ?");
    if ($stmt === false) {
        $_SESSION['error'] = "Prepare failed: " . $conn->error;
        header("Location: user.php");
        exit;
    }

    $stmt->bind_param("ssi", $email, $name, $id);
    if (!$stmt->execute()) {
        $_SESSION['error'] = "Update gagal: " . $stmt->error;
    } else {
        $_SESSION['success'] = "Data user berhasil diperbarui.";
    }
    $stmt->close();

    header("Location: user.php");
    exit;
}

// Search
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
if ($cari != '') {
    $result = $conn->query("SELECT * FROM user WHERE nama_user LIKE '%$cari%' OR email LIKE '%$cari%' ORDER BY nama_user ASC");
} else {
    $result = $conn->query("SELECT * FROM user ORDER BY nama_user ASC");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="https://cdn-icons-png.flaticon.com/512/3135/3135715.png">
    <title>Data User - Admin</title>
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


            .modal-dialog {
                max-width: 95%;
            }


            .card {
                padding: 12px;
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


            .btn-primary.my-3 {
                width: 100%;
            }


            table td,
            table th {
                font-size: 13px;
            }


            .modal-body {
                padding: 15px;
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
                <h2>Data User</h2>

                <!-- ALERT NOTIFIKASI -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $_SESSION['success'];
                        unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php elseif (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $_SESSION['error'];
                        unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <button class="btn btn-primary my-3" data-bs-toggle="modal" data-bs-target="#tambahModal">+ Tambah
                    User</button>

                <!-- Search Box -->
                <form method="get" class="d-flex mb-3">
                    <input type="text" name="cari" class="form-control me-2 search-box" placeholder="Cari user..."
                        value="<?= htmlspecialchars($cari) ?>">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>

                <div class="card shadow-sm p-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Nama User</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><?= $row['email'] ?></td>
                                            <td><?= $row['nama_user'] ?></td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#editModal<?= $row['id'] ?>">✏ Edit</button>

                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#hapusModal" data-id="<?= $row['id'] ?>">🗑 Hapus</button>
                                            </td>
                                        </tr>

                                        <!-- Modal Edit -->
                                        <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form method="post">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit User</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                            <div class="mb-3">
                                                                <label>Email</label>
                                                                <input type="email" name="email" class="form-control"
                                                                    value="<?= $row['email'] ?>" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label>Nama User</label>
                                                                <input type="text" name="nama_user" class="form-control"
                                                                    value="<?= $row['nama_user'] ?>" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" name="edit"
                                                                class="btn btn-primary">Simpan</button>
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                <?php else: ?>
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
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control"
                                required></div>
                        <div class="mb-3"><label>Nama User</label><input type="text" name="nama_user"
                                class="form-control" required></div>
                        <div class="mb-3"><label>Password</label><input type="password" name="password"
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
    <div class="modal fade" id="hapusModal" tabindex="-1">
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

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var hapusModal = document.getElementById('hapusModal');
            hapusModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var id = button.getAttribute('data-id');
                var btnHapus = document.getElementById('btnHapus');
                btnHapus.href = "user.php?hapus=" + id;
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