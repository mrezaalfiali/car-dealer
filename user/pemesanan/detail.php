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
$id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT orders.*, cars.merk, cars.tipe, cars.harga, cars.foto
    FROM orders
    JOIN cars ON cars.id=orders.car_id
    WHERE orders.id=? AND orders.customer_id=?
");
$stmt->bind_param("ii", $id, $user['id']);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if(!$order){
    header("Location: index.php");
    exit;
}

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
?>

<div class="container" style="margin-top:40px;">

    <h1>Detail Pemesanan</h1>

    <div class="card-form" style="margin-top:20px;">
        <div class="detail-grid" style="gap:30px;">
            <div>
                <img src="../../assets/images/cars/<?= $order['foto'] ?>" class="detail-image" style="width:100%;">
            </div>
            <div>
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
