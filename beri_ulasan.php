<?php
session_start();
require_once 'plugin/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id_buku'])) {
    header("Location: index.php");
    exit;
}

$id_buku = $_GET['id_buku'];

// Ambil data bukuuu
$query = "SELECT * FROM buku WHERE id_buku = '$id_buku'";
$result = mysqli_query($conn, $query);
$buku = mysqli_fetch_assoc($result);

if (!$buku) {
    echo "Buku tidak ditemukan.";
    exit;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beri Ulasan - Perpustakaan SMK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            gap: 10px;
        }

        .rating input {
            display: none;
        }

        .rating label {
            cursor: pointer;
            width: 30px;
            height: 30px;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ccc' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolygon points='12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            transition: .3s;
        }

        .rating input:checked~label,
        .rating input:checked~label~label {
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ffc107' stroke='%23ffc107' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolygon points='12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2'/%3e%3c/svg%3e");
        }

        .rating label:hover,
        .rating label:hover~label {
            transform: scale(1.1);
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold mb-2">Beri Ulasan</h3>
                            <p class="text-muted">Bagaimana pengalamanmu membaca buku ini?</p>
                        </div>

                        <div class="text-center mb-4">
                            <?php if (!empty($buku['gambar']) && file_exists('asset/img/buku/' . $buku['gambar'])): ?>
                                <img src="asset/img/buku/<?php echo htmlspecialchars($buku['gambar']); ?>" alt="<?php echo htmlspecialchars($buku['nama_buku']); ?>" class="rounded shadow-sm" style="max-height: 150px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center mx-auto rounded shadow-sm" style="width: 100px; height: 150px;">
                                    <i class="bi bi-book fs-1"></i>
                                </div>
                            <?php endif; ?>
                            <h5 class="mt-3 fw-semibold"><?php echo htmlspecialchars($buku['nama_buku']); ?></h5>
                        </div>

                        <form action="proses_ulasan.php" method="POST">
                            <input type="hidden" name="id_buku" value="<?php echo $id_buku; ?>">

                            <div class="mb-4 text-center">
                                <label class="form-label d-block fw-semibold mb-2">Rating</label>
                                <div class="rating">
                                    <input type="radio" name="rating" id="star5" value="5" required><label for="star5" title="Sempurna"></label>
                                    <input type="radio" name="rating" id="star4" value="4"><label for="star4" title="Sangat Bagus"></label>
                                    <input type="radio" name="rating" id="star3" value="3"><label for="star3" title="Bagus"></label>
                                    <input type="radio" name="rating" id="star2" value="2"><label for="star2" title="Cukup"></label>
                                    <input type="radio" name="rating" id="star1" value="1"><label for="star1" title="Buruk"></label>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="ulasan" class="form-label fw-semibold">Ulasan / Saran</label>
                                <textarea class="form-control" id="ulasan" name="ulasan" rows="4" placeholder="Tuliskan pendapatmu tentang buku ini..." required></textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary py-2 rounded-3">Kirim Ulasan</button>
                                <a href="index.php" class="btn btn-outline-secondary py-2 rounded-3">Lewati</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>