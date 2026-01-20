<?php
require_once 'plugin/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Ambil data peminjaman yang masih aktif (status 'Dipinjam' atau 'Terlambat')
if ($role == 'admin' || $role == 'petugas') {
    // Jika admin/petugas, tampilkan SEMUA buku yang sedang dipinjam
    $query = "SELECT p.*, b.nama_buku, b.gambar, a.nama as nama_peminjam 
              FROM peminjaman p 
              JOIN buku b ON p.id_buku = b.id_buku 
              JOIN akun a ON p.id_siswa = a.id_akun
              WHERE p.status_peminjaman IN ('Dipinjam', 'Terlambat')
              ORDER BY p.tanggal_penjam DESC";
} else {
    // Jika siswa/guru, tampilkan buku yang MEREKA pinjam
    $query = "SELECT p.*, b.nama_buku, b.gambar 
              FROM peminjaman p 
              JOIN buku b ON p.id_buku = b.id_buku 
              WHERE p.id_siswa = '$id_user' AND p.status_peminjaman IN ('Dipinjam', 'Terlambat')
              ORDER BY p.tanggal_penjam DESC";
}

$result = mysqli_query($conn, $query);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengembalian Buku - Perpustakaan SMK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .bg-theme {
            background: linear-gradient(135deg, #2C3E50 0%, #4CA1AF 100%);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-theme sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="asset/img/IconSMK.png" alt="Logo" width="40" height="40" class="d-inline-block align-text-top me-2">
                PerpustakaanSMK
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="buku.php">Daftar Buku</a>
                    </li>
                    <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas' || $_SESSION['role'] == 'siswa' || $_SESSION['role'] == 'guru')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="peminjaman.php">Peminjaman</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="pengembalian.php">Pengembalian</a>
                        </li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="akun.php">Akun</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="d-flex">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h2 class="fw-bold mb-4">
            <?php echo ($role == 'admin' || $role == 'petugas') ? 'Proses Pengembalian Buku' : 'Pengembalian Buku'; ?>
        </h2>

        <?php if (isset($_SESSION['flash_message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['flash_type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['flash_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash_message']);
            unset($_SESSION['flash_type']); ?>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle me-2"></i>
                        <?php echo ($role == 'admin' || $role == 'petugas') ? 'Berikut adalah daftar buku yang sedang dipinjam oleh siswa/guru.' : 'Berikut adalah buku yang sedang Anda pinjam. Klik tombol "Kembalikan" untuk mengembalikan buku.'; ?>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Buku</th>
                                    <?php if ($role == 'admin' || $role == 'petugas'): ?>
                                        <th>Peminjam</th>
                                    <?php endif; ?>
                                    <th>Tanggal Pinjam</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if (!empty($row['gambar']) && file_exists('asset/img/buku/' . $row['gambar'])): ?>
                                                    <img src="asset/img/buku/<?php echo htmlspecialchars($row['gambar']); ?>" alt="Cover" class="rounded me-3" style="width: 50px; height: 75px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded me-3" style="width: 50px; height: 75px;">
                                                        <i class="bi bi-book"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <span class="fw-semibold"><?php echo htmlspecialchars($row['nama_buku']); ?></span>
                                            </div>
                                        </td>
                                        <?php if ($role == 'admin' || $role == 'petugas'): ?>
                                            <td><?php echo htmlspecialchars($row['nama_peminjam']); ?></td>
                                        <?php endif; ?>
                                        <td><?php echo date('d F Y', strtotime($row['tanggal_penjam'])); ?></td>
                                        <td><?php echo date('d F Y', strtotime($row['tanggal_kembali'])); ?></td>
                                        <td>
                                            <?php if ($row['status_peminjaman'] == 'Terlambat'): ?>
                                                <span class="badge bg-danger">Terlambat</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Dipinjam</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="proses_kembali.php?id=<?php echo $row['id_peminjaman']; ?>&id_buku=<?php echo $row['id_buku']; ?>" class="btn btn-success btn-sm" onclick="return confirm('Apakah anda yakin ingin mengembalikan buku ini?')">
                                                <i class="bi bi-arrow-return-left me-1"></i> Kembalikan
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                        <p class="mt-3 text-muted">Tidak ada buku yang sedang dipinjam.</p>
                        <?php if ($role == 'siswa' || $role == 'guru'): ?>
                            <a href="buku.php" class="btn btn-primary bg-theme border-0">Pinjam Buku Baru</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>

</html>