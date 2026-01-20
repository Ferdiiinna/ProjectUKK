<?php
session_start();
require_once 'plugin/database.php';

// Pastikan hanya admin atau petugas yang bisa menghapus
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas')) {
    header("Location: buku.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_buku = mysqli_real_escape_string($conn, $_GET['id']);

    // 1. Ambil nama file gambar untuk dihapus
    $query_gambar = "SELECT gambar FROM buku WHERE id_buku = '$id_buku'";
    $result_gambar = mysqli_query($conn, $query_gambar);
    $data_gambar = mysqli_fetch_assoc($result_gambar);

    // 2. Hapus data terkait di tabel ulasan
    mysqli_query($conn, "DELETE FROM ulasan WHERE id_buku = '$id_buku'");

    // 3. Hapus data di tabel pengembalian yang terkait dengan peminjaman buku ini
    // Kita perlu hapus pengembalian dulu karena ada foreign key ke peminjaman
    $query_pengembalian = "DELETE pengembalian FROM pengembalian 
                          INNER JOIN peminjaman ON pengembalian.id_peminjaman = peminjaman.id_peminjaman 
                          WHERE peminjaman.id_buku = '$id_buku'";
    mysqli_query($conn, $query_pengembalian);

    // 4. Hapus data terkait di tabel peminjaman
    mysqli_query($conn, "DELETE FROM peminjaman WHERE id_buku = '$id_buku'");

    // 5. Hapus data buku
    $query_delete = "DELETE FROM buku WHERE id_buku = '$id_buku'";

    if (mysqli_query($conn, $query_delete)) {
        // Hapus file gambar jika ada
        if (!empty($data_gambar['gambar'])) {
            $path_gambar = 'asset/img/buku/' . $data_gambar['gambar'];
            if (file_exists($path_gambar)) {
                unlink($path_gambar);
            }
        }
        $_SESSION['flash_message'] = "Buku berhasil dihapus!";
        $_SESSION['flash_type'] = "success";
    } else {
        $_SESSION['flash_message'] = "Gagal menghapus buku: " . mysqli_error($conn);
        $_SESSION['flash_type'] = "danger";
    }
}

header("Location: buku.php");
exit;
