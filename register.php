<?php
// ================= KONEKSI DATABASE =================
include 'koneksi.php';

// ================= PESAN ERROR =================
$error = "";

// ================= PROSES REGISTER =================
if (isset($_POST['register'])) {

    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm   = mysqli_real_escape_string($conn, $_POST['npm']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = $_POST['password'];

    // CEK EMAIL DUPLIKAT
    $cek = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "❌ Email sudah terdaftar, silakan gunakan email lain.";
    } else {

        // HASH PASSWORD
        $password = password_hash($pass, PASSWORD_DEFAULT);

        // INSERT KE DATABASE
        $query = "INSERT INTO users (nama, npm, email, password, role)
                  VALUES ('$nama', '$npm', '$email', '$password', 'mahasiswi')";

        if (mysqli_query($conn, $query)) {
            header("Location: login.php");
            exit;
        } else {
            $error = "❌ Registrasi gagal: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | Rusunawa UMSU</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>

<section class="auth-wrapper">
    <div class="auth-card slide-up">
        <img src="umsu.png" class="logo">

        <h2>Registrasi Akun</h2>
        <p>Mahasiswi Rusunawa UMSU</p>

        <form method="POST">
            <div class="field">
                <input type="text" name="nama" required>
                <label>Nama Lengkap</label>
            </div>

            <div class="field">
                <input type="text" name="npm" required>
                <label>NPM</label>
            </div>

            <div class="field">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>

            <div class="field">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <?php if ($error): ?>
                <p style="color:red; font-size:13px; margin-bottom:10px;">
                    <?= $error ?>
                </p>
            <?php endif; ?>

            <button type="submit" name="register" class="btn">
                Daftar
            </button>
        </form>

        <span class="switch">
            Sudah punya akun?
            <a href="login.php">Login</a>
        </span>
    </div>
</section>

</body>
</html>
