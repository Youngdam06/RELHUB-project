<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login User - RELHUB</title>

<link rel="stylesheet" href="../css/login-style.css">

</head>

<body>

<div class="container">

    <div class="left-panel">

        <img src="../assets/logo.png" alt="logo">

        <h1>REL<span>HUB</span></h1>

        <div class="quote">
            "Setiap bantuan yang diberikan hari ini,
            dapat menjadi harapan bagi mereka yang
            sedang menghadapi kesulitan."
        </div>

    </div>

    <div class="right-panel">

        <div class="login-box">

            <h2>Login User</h2>

            <p class="subtitle">
                Masuk untuk melanjutkan ke platform RELHUB
            </p>


            <?php if (isset($_SESSION['sukses'])): ?>
                <div style="color: green; background-color: #d4edda; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?= $_SESSION['sukses']; unset($_SESSION['sukses']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div style="color: red; background-color: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form action="../model/proses-login.php" method="POST">
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" required>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="login-btn">Login</button>

                <div class="signup-section">
                    <p>Belum memiliki akun?</p>
                    <a href="signin-user.html" class="signup-btn">Sign Up Sekarang</a>
                </div>
            </form>

            <a href="../portal-website.html">

                ← Kembali ke Portal

            </a>

        </div>

    </div>

</div>

</body>
</html>