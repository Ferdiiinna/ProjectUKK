<?php
session_start();
require_once 'plugin/database.php';

// Cek apakah ada parameter id buku
if (!isset($_GET['id'])) {
    header("Location: buku.php");
    exit;
}

$id_buku = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data buku
$query_buku = "SELECT * FROM buku WHERE id_buku = '$id_buku'";
$result_buku = mysqli_query($conn, $query_buku);
$buku = mysqli_fetch_assoc($result_buku);

if (!$buku) {
    echo "Buku tidak ditemukan!";
    exit;
}

// Ambil ulasan buku
$query_ulasan = "SELECT ulasan.*, akun.username, akun.nama 
                 FROM ulasan 
                 JOIN akun ON ulasan.id_akun = akun.id_akun 
                 WHERE ulasan.id_buku = '$id_buku' 
                 ORDER BY ulasan.tanggal_ulasan DESC";
$result_ulasan = mysqli_query($conn, $query_ulasan);

// Hitung rata-rata rating
$query_rating = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_ulasan FROM ulasan WHERE id_buku = '$id_buku'";
$result_rating = mysqli_query($conn, $query_rating);
$data_rating = mysqli_fetch_assoc($result_rating);
$avg_rating = round($data_rating['avg_rating'] ?? 0, 1);
$total_ulasan = $data_rating['total_ulasan'];
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Buku - <?php echo htmlspecialchars($buku['nama_buku']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .text-warning {
            color: #ffc107 !important;
        }
    </style>
</head>

<body>
    <!-- Navbar (Copy dari index.php) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-theme sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="asset/img/IconSMK.png" alt="Logo" width="40" height="40" class="d-inline-block align-text-top me-2">
                PerpustakaanSMK
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="buku.php">Daftar Buku</a></li>
                    <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas' || $_SESSION['role'] == 'siswa' || $_SESSION['role'] == 'guru')): ?>
                        <li class="nav-item"><a class="nav-link" href="peminjaman.php">Peminjaman</a></li>
                        <li class="nav-item"><a class="nav-link" href="pengembalian.php">Pengembalian</a></li>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link" href="akun.php">Akun</a></li>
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
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="buku.php">Daftar Buku</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail Buku</li>
            </ol>
        </nav>

        <div class="row g-5">
            <!-- Kolom Gambar Buku -->
            <div class="col-md-4 text-center">
                <?php if (!empty($buku['gambar']) && file_exists('asset/img/buku/' . $buku['gambar'])): ?>
                    <img src="asset/img/buku/<?php echo htmlspecialchars($buku['gambar']); ?>" class="img-fluid rounded shadow w-100" alt="<?php echo htmlspecialchars($buku['nama_buku']); ?>" style="max-width: 300px;">
                <?php else: ?>
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center mx-auto rounded shadow" style="width: 100%; max-width: 300px; height: 400px;">
                        <i class="bi bi-book" style="font-size: 5rem;"></i>
                    </div>
                <?php endif; ?>

                <div class="mt-4">
                    <?php if (isset($_SESSION['role'])): ?>
                        <a href="proses_pinjam.php?id=<?php echo $buku['id_buku']; ?>" class="btn btn-primary w-75 py-2 btn-lg shadow-sm" onclick="return confirm('Apakah anda yakin ingin meminjam buku ini?')">Pinjam Buku</a>
                    <?php else: ?>
                        <button class="btn btn-secondary w-75 py-2 btn-lg shadow-sm" disabled>Login Untuk Pinjam</button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kolom Detail & Ulasan -->
            <div class="col-md-8">
                <h1 class="fw-bold mb-2"><?php echo htmlspecialchars($buku['nama_buku']); ?></h1>
                <div class="d-flex align-items-center mb-4">
                    <div class="text-warning me-2">
                        <span class="fw-bold fs-5"><?php echo $avg_rating; ?></span>
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            echo ($i <= round($avg_rating)) ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
                        }
                        ?>
                    </div>
                    <span class="text-muted">(<?php echo $total_ulasan; ?> ulasan)</span>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td class="text-muted w-25">Pengarang</td>
                                <td class="fw-semibold">: <?php echo htmlspecialchars($buku['pengarang']); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Penerbit</td>
                                <td class="fw-semibold">: <?php echo htmlspecialchars($buku['penerbit']); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Tahun</td>
                                <td class="fw-semibold">: <?php echo htmlspecialchars($buku['tahun terbit']); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Kategori</td>
                                <td class="fw-semibold">: <?php echo htmlspecialchars($buku['jenis_buku']); ?></td>
                            </tr>
                            <tr>
                                <td class="text-muted">Stok</td>
                                <td class="fw-semibold">: <?php echo htmlspecialchars($buku['stok_buku']); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr class="my-5">

                <!-- Daftar Ulasan -->
                <h3 class="fw-bold mb-4">Ulasan Pembaca</h3>

                <?php if (mysqli_num_rows($result_ulasan) > 0): ?>
                    <div class="vstack gap-4">
                        <?php while ($ulasan = mysqli_fetch_assoc($result_ulasan)): ?>
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="fw-bold mb-0">
                                            <i class="bi bi-person-circle me-2 text-secondary"></i>
                                            <?php
                                            // Masking nama (e.g. "Budi Santoso" -> "B***")
                                            $displayName = $ulasan['nama'] ?? $ulasan['username'];
                                            if (strlen($displayName) > 1) {
                                                echo htmlspecialchars(substr($displayName, 0, 1) . str_repeat('*', strlen($displayName) - 1)); // Atau fix 3 bintang: . '***'
                                                // Jika ingin fix 3 bintang saja:
                                                // echo htmlspecialchars(substr($displayName, 0, 1) . '***');
                                            } else {
                                                echo htmlspecialchars($displayName);
                                            }
                                            ?>
                                        </h6>
                                        <small class="text-muted"><?php echo date('d M Y', strtotime($ulasan['tanggal_ulasan'])); ?></small>
                                    </div>
                                    <div class="mb-2 text-warning small">
                                        <?php
                                        for ($i = 1; $i <= 5; $i++) {
                                            echo ($i <= $ulasan['rating']) ? '<i class="bi bi-star-fill"></i>' : '<i class="bi bi-star"></i>';
                                        }
                                        ?>
                                    </div>
                                    <p class="mb-0 text-secondary"><?php echo nl2br(htmlspecialchars($ulasan['ulasan'])); ?></p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-light text-center border">
                        <p class="mb-0 text-muted">Belum ada ulasan untuk buku ini.</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>