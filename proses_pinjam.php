<?php
require_once 'plugin/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash_message'] = "Anda harus login terlebih dahulu!";
    $_SESSION['flash_type'] = "danger";
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] != 'siswa' && $_SESSION['role'] != 'guru') {
    $_SESSION['flash_message'] = "Hanya Siswa dan Guru yang dapat meminjam buku!";
    $_SESSION['flash_type'] = "danger";
    header("Location: buku.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_buku = $_GET['id'];
    $id_siswa = $_SESSION['user_id'];
    $tanggal_pinjam = date('Y-m-d');
    $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));
    $status = 'Dipinjam';

    // Cek stok buku
    $cek_stok = mysqli_query($conn, "SELECT stok_buku FROM buku WHERE id_buku = '$id_buku'");
    $data_buku = mysqli_fetch_assoc($cek_stok);

    if ($data_buku['stok_buku'] > 0) {
        // Kurangi stok
        $kurang_stok = mysqli_query($conn, "UPDATE buku SET stok_buku = stok_buku - 1 WHERE id_buku = '$id_buku'");

        if ($kurang_stok) {
            // Insert ke tabel peminjaman
            $query = "INSERT INTO peminjaman (id_buku, id_siswa, tanggal_penjam, tanggal_kembali, status_peminjaman) VALUES ('$id_buku', '$id_siswa', '$tanggal_pinjam', '$tanggal_kembali', '$status')";

            if (mysqli_query($conn, $query)) {
                $_SESSION['flash_message'] = "Buku berhasil dipinjam! Silakan kembalikan sebelum tanggal " . date('d F Y', strtotime($tanggal_kembali));
                $_SESSION['flash_type'] = "success";
                header("Location: peminjaman.php");
                exit;
            } else {
                $_SESSION['flash_message'] = "Gagal meminjam buku: " . mysqli_error($conn);
                $_SESSION['flash_type'] = "danger";
                header("Location: buku.php");
                exit;
            }
        } else {
            $_SESSION['flash_message'] = "Gagal update stok buku.";
            $_SESSION['flash_type'] = "danger";
            header("Location: buku.php");
            exit;
        }
    } else {
        $_SESSION['flash_message'] = "Stok buku habis!";
        $_SESSION['flash_type'] = "danger";
        header("Location: buku.php");
        exit;
    }
} else {
    header("Location: buku.php");
}
