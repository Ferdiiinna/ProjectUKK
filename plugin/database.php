<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sistem_perpustakaan";

$conn = mysqli_connect($host, $user, $pass, $db);


// Auto update status terlambat
$today = date('Y-m-d');
$query_update_terlambat = "UPDATE peminjaman SET status_peminjaman = 'Terlambat' WHERE tanggal_kembali < '$today' AND status_peminjaman = 'Dipinjam'";

// Eksekusi query hanya jika koneksi berhasil
if ($conn) {
    mysqli_query($conn, $query_update_terlambat);
}
