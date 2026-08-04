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

$stmt = $conn->prepare("
    SELECT orders.*, cars.merk, cars.tipe, cars.harga, cars.foto, customers.nama, customers.email
    FROM orders
    JOIN cars ON cars.id=orders.car_id
    JOIN customers ON customers.id=orders.customer_id
    WHERE orders.id=?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if(!$order){
    header("Location: index.php");
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Detail Pemesanan</h1>
        <a href="index.php" class="btn-reset">Kembali</a>
    </div>

    <div class="card-form">
        <div class="detail-grid" style="gap:30px;">
            <div>
                <img src="../../assets/images/cars/<?= $order['foto'] ?>" class="detail-image" style="width:100%; max-width:400px;">
            </div>
            <div>
                <div class="form-group">
                    <label>Customer</label>
                    <p><?= e($order['nama']) ?> (<?= e($order['email']) ?>)</p>
                </div>
                <div class="form-group">
                    <label>Mobil</label>
                    <p><?= e($order['merk'].' '.$order['tipe']) ?></p>
                </div>
                <div class="form-group">
                    <label>Harga</label>
                    <p><?= rupiah($order['harga']) ?></p>
                </div>
                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <p><?= e($order['payment_method']) ?></p>
                </div>
                <?php if($order['payment_method']=='Kredit'): ?>
                <div class="form-group">
                    <label>DP</label>
                    <p><?= rupiah($order['dp']) ?></p>
                </div>
                <div class="form-group">
                    <label>Bunga</label>
                    <p><?= $order['interest'] ?>%</p>
                </div>
                <div class="form-group">
                    <label>Tenor</label>
                    <p><?= $order['tenor'] ?> bulan</p>
                </div>
                <?php endif; ?>
                <div class="form-group">
                    <label>Status</label>
                    <p><span class="badge"><?= e($order['status']) ?></span></p>
                </div>
            </div>
        </div>
    </div>

</div>

<?php require_once "../../includes/footer.php"; ?>
