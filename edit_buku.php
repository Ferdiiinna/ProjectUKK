<?php
require_once 'plugin/database.php';
session_start();

// Cek apakah user sudah login dan memiliki role admin atau petugas
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas')) {
    echo "<script>alert('Anda tidak memiliki akses ke halaman ini!'); window.location.href='buku.php';</script>";
    exit;
}

$success = '';
$error = '';

// Cek apakah ada ID buku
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
    echo "<script>alert('Buku tidak ditemukan!'); window.location.href='buku.php';</script>";
    exit;
}

if (isset($_POST['submit'])) {
    $nama_buku = mysqli_real_escape_string($conn, $_POST['nama_buku']);
    $jenis_buku = mysqli_real_escape_string($conn, $_POST['jenis_buku']);
    $pengarang = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $penerbit = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun_terbit = mysqli_real_escape_string($conn, $_POST['tahun_terbit']);
    $stok_buku = mysqli_real_escape_string($conn, $_POST['stok_buku']);

    if (empty($nama_buku) || empty($jenis_buku) || empty($pengarang) || empty($penerbit) || empty($tahun_terbit) || empty($stok_buku)) {
        $error = "Semua kolom wajib diisi!";
    } else {
        // Upload Gambar (jika ada)
        $gambar_db = $buku['gambar']; // Gunakan gambar lama sebagai default

        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $gambar = $_FILES['gambar']['name'];
            $tmp_name = $_FILES['gambar']['tmp_name'];
            $file_size = $_FILES['gambar']['size'];
            $file_type = $_FILES['gambar']['type'];
            $upload_dir = "asset/img/buku/";

            // Validasi ukuran file (max 2MB)
            if ($file_size > 2 * 1024 * 1024) {
                $error = "Ukuran file terlalu besar! Maksimal 2MB.";
            } else {
                // Validasi tipe file
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                $file_extension = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));

                $allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif'];
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime_type = finfo_file($finfo, $tmp_name);
                finfo_close($finfo);

                if (!in_array($file_extension, $allowed_extensions) || !in_array($mime_type, $allowed_mime_types)) {
                    $error = "Format file tidak valid! Hanya diperbolehkan JPG, JPEG, PNG, dan GIF.";
                } else {
                    // Buat direktori jika belum ada
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }

                    $new_filename = uniqid() . '.' . $file_extension;

                    if (move_uploaded_file($tmp_name, $upload_dir . $new_filename)) {
                        // Hapus gambar lama jika ada
                        if (!empty($buku['gambar']) && file_exists($upload_dir . $buku['gambar'])) {
                            unlink($upload_dir . $buku['gambar']);
                        }
                        $gambar_db = $new_filename;
                    } else {
                        $error = "Gagal mengupload gambar.";
                    }
                }
            }
        }

        if (!$error) {
            $query = "UPDATE buku SET 
                      nama_buku = '$nama_buku', 
                      jenis_buku = '$jenis_buku', 
                      pengarang = '$pengarang', 
                      penerbit = '$penerbit', 
                      `tahun terbit` = '$tahun_terbit', 
                      stok_buku = '$stok_buku', 
                      gambar = '$gambar_db' 
                      WHERE id_buku = '$id_buku'";

            if (mysqli_query($conn, $query)) {
                $_SESSION['flash_message'] = "Buku berhasil diupdate!";
                $_SESSION['flash_type'] = "success";
                header("Location: buku.php");
                exit;
            } else {
                $error = "Gagal mengupdate buku: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Buku - Perpustakaan SMK</title>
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

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
        }

        .preview-image {
            max-width: 200px;
            max-height: 250px;
            object-fit: cover;
            border-radius: 8px;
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
                        <a class="nav-link active" href="buku.php">Daftar Buku</a>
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
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">Edit Buku</h2>
                    <a href="buku.php" class="btn btn-secondary"><i class="bi bi-arrow-left me-2"></i>Kembali</a>
                </div>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="form-container">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="nama_buku" class="form-label">Nama Buku</label>
                            <input type="text" class="form-control" id="nama_buku" name="nama_buku" value="<?php echo htmlspecialchars($buku['nama_buku']); ?>" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jenis_buku" class="form-label">Jenis Buku</label>
                                <select class="form-select" id="jenis_buku" name="jenis_buku" required>
                                    <option value="">Pilih Jenis...</option>
                                    <option value="Pelajaran" <?php echo ($buku['jenis_buku'] == 'Pelajaran') ? 'selected' : ''; ?>>Pelajaran</option>
                                    <option value="Novel" <?php echo ($buku['jenis_buku'] == 'Novel') ? 'selected' : ''; ?>>Novel</option>
                                    <option value="Komik" <?php echo ($buku['jenis_buku'] == 'Komik') ? 'selected' : ''; ?>>Komik</option>
                                    <option value="Ensiklopedia" <?php echo ($buku['jenis_buku'] == 'Ensiklopedia') ? 'selected' : ''; ?>>Ensiklopedia</option>
                                    <option value="Biografi" <?php echo ($buku['jenis_buku'] == 'Biografi') ? 'selected' : ''; ?>>Biografi</option>
                                    <option value="Lainnya" <?php echo ($buku['jenis_buku'] == 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                                <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" min="1900" max="2099" value="<?php echo htmlspecialchars($buku['tahun terbit']); ?>" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="pengarang" class="form-label">Pengarang</label>
                            <input type="text" class="form-control" id="pengarang" name="pengarang" value="<?php echo htmlspecialchars($buku['pengarang']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="penerbit" class="form-label">Penerbit</label>
                            <input type="text" class="form-control" id="penerbit" name="penerbit" value="<?php echo htmlspecialchars($buku['penerbit']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="stok_buku" class="form-label">Stok Buku</label>
                            <input type="number" class="form-control" id="stok_buku" name="stok_buku" min="1" value="<?php echo htmlspecialchars($buku['stok_buku']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Sampul</label>
                            <?php if (!empty($buku['gambar']) && file_exists('asset/img/buku/' . $buku['gambar'])): ?>
                                <div class="mb-2">
                                    <p class="text-muted small mb-1">Gambar saat ini:</p>
                                    <img src="asset/img/buku/<?php echo htmlspecialchars($buku['gambar']); ?>" alt="Current Cover" class="preview-image">
                                </div>
                            <?php endif; ?>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                            <div class="form-text">Format: JPG, JPEG, PNG. Maksimal 2MB. Kosongkan jika tidak ingin mengganti gambar.</div>
                        </div>
                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" name="submit" class="btn btn-warning btn-lg border-0 fw-bold">Update Buku</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>

</html>