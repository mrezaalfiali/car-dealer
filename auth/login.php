<?php

require_once "../includes/header.php";

?>

<div class="login-page">

    <form action="../process/auth/login.php" method="POST" class="login-card">
        <h2>Selamat Datang</h2>
        <p class="subtitle">Masuk ke akun Anda</p>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role">
                <option value="customer">Customer</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <button type="submit">
            <i class="fa-solid fa-right-to-bracket"></i> Masuk
        </button>

        <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
    </form>

</div>

<?php

require_once "../includes/footer.php";

?>
