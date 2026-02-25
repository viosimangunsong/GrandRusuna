<?php
session_start();
include 'koneksi.php';

$error = "";

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($query) === 1) {

        $user = mysqli_fetch_assoc($query);

        // 🔒 CEK PASSWORD (HASH / NON-HASH)
        if (
            password_verify($pass, $user['password']) ||
            $pass === $user['password']
        ) {

            session_regenerate_id(true);

            // ✅ SESSION GLOBAL (FIX)
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = strtolower(trim($user['role']));

            // ✅ REDIRECT SESUAI ROLE (ANTI ERROR)
            if ($_SESSION['role'] === 'admin') {
                $_SESSION['admin'] = true;
                header("Location: admin/dashboard.php");
            } else {
                header("Location: mahasiswa/dashboard.php");
            }
            exit;

        } else {
            $error = "❌ Password salah";
        }

    } else {
        $error = "❌ Email tidak terdaftar";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Rusunawa UMSU</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>
<body>

<section class="auth-wrapper">
    <div class="auth-card slide-up">
        <img src="umsu.png" class="logo">

        <h2>Selamat Datang</h2>
        <p>Login Sistem Rusunawa UMSU</p>

        <?php if ($error): ?>
            <p style="color:red; font-size:13px; margin-bottom:10px;">
                <?= $error ?>
            </p>
        <?php endif; ?>

        <form method="POST">
            <div class="field">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>

            <div class="field">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <button type="submit" name="login" class="btn">
                Masuk
            </button>
        </form>

        <span class="switch">
            Belum punya akun?
            <a href="register.php">Daftar</a>
        </span>
    </div>
</section>

</body>
</html>
