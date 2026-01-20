<?php
ob_start();
session_start();
require_once 'plugin/database.php';

// Ambil data buku dari database
$query = "SELECT * FROM buku";

// Fitur Pencarian
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $query .= " WHERE nama_buku LIKE '%$search%' OR pengarang LIKE '%$search%' OR penerbit LIKE '%$search%' OR jenis_buku LIKE '%$search%'";
}

$result = mysqli_query($conn, $query);
ob_clean();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Buku - Perpustakaan SMK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .bg-theme {
            background: linear-gradient(135deg, #2C3E50 0%, #4CA1AF 100%);
        }

        .card-book {
            transition: transform 0.3s;
        }

        .card-book:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-theme sticky-top shadow-sm">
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
                        <a class="nav-link active" aria-current="page" href="buku.php">Daftar Buku</a>
                    </li>
                    <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas' || $_SESSION['role'] == 'siswa' || $_SESSION['role'] == 'guru')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="peminjaman.php">Peminjaman</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="pengembalian.php">Pengembalian</a>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold m-0">Daftar Buku Perpustakaan</h2>
            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas')): ?>
                <a href="tambah_buku.php" class="btn btn-success"><i class="bi bi-plus-lg me-2"></i>Tambah Buku</a>
            <?php endif; ?>
        </div>

        <!-- Flash Message -->
        <?php if (isset($_SESSION['flash_message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['flash_type']; ?> alert-dismissible fade show mb-4" role="alert">
                <?php echo $_SESSION['flash_message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['flash_message']);
            unset($_SESSION['flash_type']); ?>
        <?php endif; ?>

        <!-- Search Form -->
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto">
                <form action="" method="GET" class="position-relative">
                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden bg-white border">
                        <span class="input-group-text border-0 bg-white ps-4 text-muted">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="search" name="search" class="form-control border-0 ps-2" placeholder="Cari judul, pengarang, penerbit..." aria-label="Search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                        <button class="btn btn-primary px-4 fw-bold" type="submit">Cari</button>
                    </div>
                    <?php if (isset($_GET['search'])): ?>
                        <div class="text-center mt-2">
                            <a href="buku.php" class="text-decoration-none text-muted small hover-underline">
                                <i class="bi bi-x-circle me-1"></i>Hapus pencarian
                            </a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Book Grid -->
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm card-book border-0 position-relative">
                            <?php if (isset($_SESSION['role']) && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'petugas')): ?>
                                <div class="position-absolute top-0 end-0 m-2" style="z-index: 10;">
                                    <a href="edit_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-warning btn-sm rounded-circle me-1" style="width: 32px; height: 32px; padding: 0; line-height: 32px;" title="Edit Buku">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <a href="hapus_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-danger btn-sm rounded-circle" style="width: 32px; height: 32px; padding: 0; line-height: 32px;" onclick="return confirm('Yakin ingin menghapus buku ini? Semua data peminjaman dan ulasan terkait juga akan terhapus.')" title="Hapus Buku">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($row['gambar']) && file_exists('asset/img/buku/' . $row['gambar'])): ?>
                                <img src="asset/img/buku/<?php echo htmlspecialchars($row['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['nama_buku']); ?>" style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi bi-book" style="font-size: 4rem;"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title text-truncate" title="<?php echo htmlspecialchars($row['nama_buku']); ?>">
                                    <a href="detail_buku.php?id=<?php echo $row['id_buku']; ?>" class="text-decoration-none text-dark stretched-link">
                                        <?php echo htmlspecialchars($row['nama_buku']); ?>
                                    </a>
                                </h5>
                                <p class="card-text small text-muted mb-1">
                                    <i class="bi bi-person me-1"></i> <?php echo htmlspecialchars($row['pengarang']); ?>
                                </p>
                                <p class="card-text small text-muted mb-1">
                                    <i class="bi bi-building me-1"></i> <?php echo htmlspecialchars($row['penerbit']); ?>
                                </p>
                                <p class="card-text small text-muted mb-2">
                                    <i class="bi bi-calendar me-1"></i> <?php echo htmlspecialchars($row['tahun terbit']); ?>
                                </p>
                                <span class="badge bg-primary"><?php echo htmlspecialchars($row['jenis_buku']); ?></span>
                                <span class="badge bg-success">Stok: <?php echo htmlspecialchars($row['stok_buku']); ?></span>
                            </div>
                            <div class="card-footer bg-white border-top-0">
                                <?php if (isset($_SESSION['role'])): ?>
                                    <a href="proses_pinjam.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-outline-primary w-100 btn-sm position-relative" style="z-index: 2;" onclick="return confirm('Apakah anda yakin ingin meminjam buku ini?')">Pinjam</a>
                                <?php else: ?>
                                    <button class="btn btn-secondary w-100 btn-sm" disabled>Login Terlebih Dahulu</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">Belum ada data buku.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>

</html>