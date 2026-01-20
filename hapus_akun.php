<?php
require_once 'plugin/database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id_akun = $_GET['id'];

    // Cegah menghapus akun sendiri
    if ($id_akun == $_SESSION['user_id']) {
        echo "<script>alert('Anda tidak dapat menghapus akun Anda sendiri!'); window.location.href='akun.php';</script>";
        exit;
    }

    $query = "DELETE FROM akun WHERE id_akun = '$id_akun'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Akun berhasil dihapus!'); window.location.href='akun.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus akun: " . mysqli_error($conn) . "'); window.location.href='akun.php';</script>";
    }
} else {
    header("Location: akun.php");
}
