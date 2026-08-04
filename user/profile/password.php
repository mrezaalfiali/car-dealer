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

    $oldPass = $_POST['old_password'];
    $newPass = $_POST['new_password'];
    $confirmPass = $_POST['confirm_password'];

    $stmt = $conn->prepare("SELECT password FROM customers WHERE id=?");
    $stmt->bind_param("i", $user['id']);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();

    if(!password_verify($oldPass, $data['password'])){
        echo "<script>alert('Password lama salah!'); history.back();</script>";
        exit;
    }

    if($newPass != $confirmPass){
        echo "<script>alert('Konfirmasi password tidak cocok!'); history.back();</script>";
        exit;
    }

    $hash = password_hash($newPass, PASSWORD_DEFAULT);

    $stmt2 = $conn->prepare("UPDATE customers SET password=? WHERE id=?");
    $stmt2->bind_param("si", $hash, $user['id']);
    $stmt2->execute();

    echo "<script>alert('Password berhasil diubah!'); location.href='index.php';</script>";
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
?>

<div class="container" style="margin-top:40px;">

    <h1>Ganti Password</h1>

    <form method="POST" class="card-form" style="margin-top:20px;">
        <div class="form-group">
            <label>Password Lama</label>
            <input type="password" name="old_password" required>
        </div>
        <div class="form-group">
            <label>Password Baru</label>
            <input type="password" name="new_password" required>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button class="btn-primary" style="margin-top:10px;">Simpan</button>
    </form>

</div>

<?php require_once "../../includes/footer.php"; ?>
