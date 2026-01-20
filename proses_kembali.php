<?php
require_once 'plugin/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['flash_message'] = "Anda harus login terlebih dahulu!";
    $_SESSION['flash_type'] = "danger";
    header("Location: login.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['id_buku'])) {
    $id_peminjaman = $_GET['id'];
    $id_buku = $_GET['id_buku'];
    $tanggal_kembali_aktual = date('Y-m-d');

    // Hitung denda
    // Ambil tanggal jatuh tempo dan id_siswa untuk validasi
    $query_cek = "SELECT tanggal_kembali, id_siswa FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'";
    $result_cek = mysqli_query($conn, $query_cek);

    if (mysqli_num_rows($result_cek) == 0) {
        $_SESSION['flash_message'] = "Data peminjaman tidak ditemukan!";
        $_SESSION['flash_type'] = "danger";
        header("Location: pengembalian.php");
        exit;
    }

    $data_pinjam = mysqli_fetch_assoc($result_cek);

    // Validasi hak akses: Admin/Petugas boleh semua, Siswa/Guru hanya punya sendiri
    if ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'petugas') {
        if ($data_pinjam['id_siswa'] != $_SESSION['user_id']) {
            $_SESSION['flash_message'] = "Anda tidak berhak mengembalikan buku ini!";
            $_SESSION['flash_type'] = "danger";
            header("Location: pengembalian.php");
            exit;
        }
    }

    $jatuh_tempo = $data_pinjam['tanggal_kembali'];
    $denda = 0;

    if ($tanggal_kembali_aktual > $jatuh_tempo) {
        $tgl1 = new DateTime($jatuh_tempo);
        $tgl2 = new DateTime($tanggal_kembali_aktual);
        $selisih = $tgl2->diff($tgl1);
        $hari_terlambat = $selisih->days;
        $denda = $hari_terlambat * 1000; // Denda Rp 1.000 per hari
    }

    // Update status peminjaman
    $query_update = "UPDATE peminjaman SET status_peminjaman = 'Dikembalikan', denda = '$denda' WHERE id_peminjaman = '$id_peminjaman'";

    if (mysqli_query($conn, $query_update)) {
        // [NEW] Insert ke tabel pengembalian
        $query_insert_kembali = "INSERT INTO pengembalian (id_peminjaman, tgl_pengembalian, denda) VALUES ('$id_peminjaman', '$tanggal_kembali_aktual', '$denda')";
        mysqli_query($conn, $query_insert_kembali);

        // Kembalikan stok buku
        $query_stok = "UPDATE buku SET stok_buku = stok_buku + 1 WHERE id_buku = '$id_buku'";
        mysqli_query($conn, $query_stok);

        $pesan = "Buku berhasil dikembalikan!";
        if ($denda > 0) {
            $pesan .= " Anda terkena denda sebesar Rp " . number_format($denda, 0, ',', '.');
        }

        $_SESSION['flash_message'] = $pesan;
        $_SESSION['flash_type'] = "success";

        // [NEW] Jika siswa, arahkan ke halaman ulasan
        if ($_SESSION['role'] == 'siswa') {
            header("Location: beri_ulasan.php?id_buku=$id_buku");
        } else {
            header("Location: peminjaman.php");
        }
        exit;
    } else {
        $_SESSION['flash_message'] = "Gagal mengembalikan buku: " . mysqli_error($conn);
        $_SESSION['flash_type'] = "danger";
        header("Location: pengembalian.php");
        exit;
    }
} else {
    header("Location: pengembalian.php");
}
