<?php

require_once "../includes/header.php";

?>

<div class="login-page">

    <form action="../process/auth/register.php" method="POST" class="login-card">
        <h2>Daftar Akun</h2>
        <p class="subtitle">Buat akun baru untuk mulai berbelanja</p>

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit">
            <i class="fa-solid fa-user-plus"></i> Daftar
        </button>

        <p>Sudah punya akun? <a href="login.php">Masuk</a></p>
    </form>

</div>

<?php

require_once "../includes/footer.php";

?>
