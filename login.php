<?php
session_start();
require_once 'plugin/database.php';

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Username dan Password wajib diisi!";
    } else {
        // Cek user di database
        $query = "SELECT * FROM akun WHERE username = '$username'";

        try {
            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                // Verifikasi password
                if (password_verify($password, $row['password'])) {
                    // Password hash matches
                    $_SESSION['user_id'] = $row['id_akun'];
                    $_SESSION['role'] = $row['role'];
                    header("Location: index.php");
                    exit;
                } elseif ($password == $row['password']) {
                    // Legacy plain text password matches - upgrade to hash
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $userId = $row['id_akun'];
                    mysqli_query($conn, "UPDATE akun SET password = '$newHash' WHERE id_akun = '$userId'");

                    $_SESSION['user_id'] = $row['id_akun'];
                    $_SESSION['role'] = $row['role'];
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Password salah!";
                }
            } else {
                $error = "Username tidak ditemukan!";
            }
        } catch (mysqli_sql_exception $e) {
            $error = "Terjadi kesalahan database: " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.104.2">
    <title>Login - Perpustakaan SMK</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.2/examples/sign-in/">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Custom styles for this template -->
    <link href="asset/style/login.css" rel="stylesheet">
</head>

<body class="text-center">

    <main class="form-signin w-100 m-auto">
        <form method="POST" action="">
            <div class="logo-container mb-4">
                <img class="mb-2" src="asset/img/IconSMK.png" alt="" width="100" height="120">
            </div>
            <h1 class="h3 mb-3 fw-bold text-white">Perpustakaan<span class="text-warning">SMK</span></h1>
            <p class="text-white-50 mb-4">Please sign in to continue</p>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="form-floating mb-3">
                <input type="text" class="form-control" id="floatingInput" name="username" placeholder="Username" required>
                <label for="floatingInput"><i class="bi bi-person-fill me-2"></i>Username</label>
            </div>
            <div class="form-floating mb-4">
                <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password" required>
                <label for="floatingPassword"><i class="bi bi-lock-fill me-2"></i>Password</label>
            </div>

            <div class="mb-4 text-start">
                <label>
                    <span class="text-white">Don't have an account? </span><a href="register.php" class="text-decoration-none fw-bold text-warning hover-underline">Register</a>
                </label>
            </div>
            <button class="w-100 btn btn-lg btn-primary btn-login" type="submit" name="login">Sign in</button>
            <p class="mt-5 mb-3 text-white-50">&copy; 2026 Perpustakaan SMK</p>
        </form>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
