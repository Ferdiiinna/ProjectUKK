<?php
session_start();
require_once 'plugin/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_buku = $_POST['id_buku'];
    $id_akun = $_SESSION['user_id'];
    $rating = $_POST['rating'];
    $ulasan = mysqli_real_escape_string($conn, $_POST['ulasan']);
    $tanggal_ulasan = date('Y-m-d');

    $query = "INSERT INTO ulasan (id_buku, id_akun, rating, ulasan, tanggal_ulasan) VALUES ('$id_buku', '$id_akun', '$rating', '$ulasan', '$tanggal_ulasan')";

    if (mysqli_query($conn, $query)) {
        $_SESSION['flash_message'] = "Terima kasih atas ulasanmu!";
        $_SESSION['flash_type'] = "success";
    } else {
        $_SESSION['flash_message'] = "Gagal mengirim ulasan: " . mysqli_error($conn);
        $_SESSION['flash_type'] = "danger";
    }

    header("Location: index.php");
    exit;
} else {
    header("Location: index.php");
    exit;
}
