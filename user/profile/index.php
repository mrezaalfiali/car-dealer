<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";
require_once "../../helpers/functions.php";

if(!isCustomer()){
    header("Location: ../../auth/login.php");
    exit;
}

$user = user();

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
?>

<div class="container" style="margin-top:40px;">

    <h1>Profil Saya</h1>

    <div class="card-form" style="margin-top:20px;">
        <div class="form-group">
            <label>Nama</label>
            <p><?= e($user['nama']) ?></p>
        </div>
        <div class="form-group">
            <label>Username</label>
            <p><?= e($user['username']) ?></p>
        </div>
        <div class="form-group">
            <label>Role</label>
            <p><?= e(ucfirst($user['role'])) ?></p>
        </div>
        <div style="display:flex; gap:10px; margin-top:20px;">
            <a href="edit.php" class="btn-primary">Edit Profil</a>
            <a href="password.php" class="btn-reset">Ganti Password</a>
        </div>
    </div>

</div>

<?php require_once "../../includes/footer.php"; ?>
