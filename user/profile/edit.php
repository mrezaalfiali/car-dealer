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

if($_SERVER['REQUEST_METHOD']=='POST'){

    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);

    $stmt = $conn->prepare("UPDATE customers SET nama=?, username=? WHERE id=?");
    $stmt->bind_param("ssi", $nama, $username, $user['id']);
    $stmt->execute();

    $_SESSION['user']['nama'] = $nama;
    $_SESSION['user']['username'] = $username;

    header("Location: index.php");
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
?>

<div class="container" style="margin-top:40px;">

    <h1>Edit Profil</h1>

    <form method="POST" class="card-form" style="margin-top:20px;">
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" value="<?= e($user['nama']) ?>" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="<?= e($user['username']) ?>" required>
        </div>
        <button class="btn-primary" style="margin-top:10px;">Simpan</button>
    </form>

</div>

<?php require_once "../../includes/footer.php"; ?>
