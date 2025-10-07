<?php
require 'db.php';

// Ambil keyword pencarian
$keyword = isset($_GET['cari']) ? $_GET['cari'] : '';

if ($keyword != '') {
    $stmt = $conn->prepare("SELECT * FROM user WHERE nama_user LIKE ? OR id LIKE ? ORDER BY nama_user ASC");
    $like = "%$keyword%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM user ORDER BY nama_user ASC");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png"
        href="https://2.bp.blogspot.com/-Cw0FKSQtPcg/TVYWdjnXMfI/AAAAAAAACl4/eAKhIyaTp7Y/s1600/smkmerahputih.gif">
    <title>Data Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .search-box {
            display: flex;
            gap: 8px;
            max-width: 350px;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Data Siswa</h2>
        </div>

        <!-- Search -->
        <form method="get" class="mb-3">
            <div class="search-box">
                <input type="text" name="cari" class="form-control" placeholder="Cari ID atau User"
                    value="<?= htmlspecialchars($keyword) ?>">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="index.php" class="btn btn-secondary btn-kembali">Kembali</a>
            </div>
        </form>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Nama User</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= $row['email'] ?></td>
                                    <td><?= $row['nama_user'] ?></td>
                                </tr>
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
    </div>
</body>

</html>