<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";
require_once "../../helpers/functions.php";

if(!isAdmin()){
    header("Location: ../../auth/login.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM cars WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$mobil = $stmt->get_result()->fetch_assoc();

if(!$mobil){
    header("Location: index.php");
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Detail Mobil</h1>
        <a href="index.php" class="btn-reset">Kembali</a>
    </div>

    <div class="card-form">
        <div class="detail-grid" style="gap:30px;">
            <div>
                <img src="../../assets/images/cars/<?= $mobil['foto'] ?>" class="detail-image" style="width:100%; max-width:400px;">
            </div>
            <div>
                <div class="form-group">
                    <label>Nomor Mesin</label>
                    <p><?= e($mobil['nomor_mesin']) ?></p>
                </div>
                <div class="form-group">
                    <label>Merk</label>
                    <p><?= e($mobil['merk']) ?></p>
                </div>
                <div class="form-group">
                    <label>Tipe</label>
                    <p><?= e($mobil['tipe']) ?></p>
                </div>
                <div class="form-group">
                    <label>Tahun</label>
                    <p><?= $mobil['tahun'] ?></p>
                </div>
                <div class="form-group">
                    <label>Transmisi</label>
                    <p><?= e($mobil['transmisi']) ?></p>
                </div>
                <div class="form-group">
                    <label>Harga</label>
                    <p><?= rupiah($mobil['harga']) ?></p>
                </div>
                <div class="form-group">
                    <label>Warna</label>
                    <p><?= e($mobil['warna']) ?></p>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <p><span class="badge"><?= e($mobil['status']) ?></span></p>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <p><?= e($mobil['deskripsi']) ?></p>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once "../../includes/footer.php"; ?>
