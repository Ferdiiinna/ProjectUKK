<?php
require_once 'plugin/database.php';

$query = "CREATE TABLE IF NOT EXISTS ulasan (
    id_ulasan INT AUTO_INCREMENT PRIMARY KEY,
    id_buku INT NOT NULL,
    id_akun INT NOT NULL,
    rating INT NOT NULL,
    ulasan TEXT NOT NULL,
    tanggal_ulasan DATE NOT NULL,
    FOREIGN KEY (id_buku) REFERENCES buku(id_buku),
    FOREIGN KEY (id_akun) REFERENCES akun(id_akun)
)";

if (mysqli_query($conn, $query)) {
    echo "Tabel ulasan berhasil dibuat.";
} else {
    echo "Error creating table: " . mysqli_error($conn);
}
