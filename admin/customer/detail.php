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

$stmt = $conn->prepare("SELECT * FROM customers WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$customer = $stmt->get_result()->fetch_assoc();

if(!$customer){
    header("Location: index.php");
    exit;
}

$stmt2 = $conn->prepare("
    SELECT orders.*, cars.merk, cars.tipe, cars.harga
    FROM orders
    JOIN cars ON cars.id=orders.car_id
    WHERE orders.customer_id=?
    ORDER BY orders.id DESC
");
$stmt2->bind_param("i", $id);
$stmt2->execute();
$orders = $stmt2->get_result();

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Detail Customer</h1>
        <a href="index.php" class="btn-reset">Kembali</a>
    </div>

    <div class="card-form">
        <div class="form-group">
            <label>Nama</label>
            <p><?= e($customer['nama']) ?></p>
        </div>
        <div class="form-group">
            <label>Username</label>
            <p><?= e($customer['username']) ?></p>
        </div>
        <div class="form-group">
            <label>Email</label>
            <p><?= e($customer['email']) ?></p>
        </div>
    </div>

    <h2 style="margin-top:30px;">Riwayat Pesanan</h2>
    <table class="table" style="margin-top:15px;">
        <thead>
            <tr>
                <th>No</th>
                <th>Mobil</th>
                <th>Harga</th>
                <th>Metode Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no=1;
        while($o=$orders->fetch_assoc()):
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= e($o['merk'].' '.$o['tipe']) ?></td>
            <td><?= rupiah($o['harga']) ?></td>
            <td><?= e($o['payment_method']) ?></td>
            <td><span class="badge"><?= e($o['status']) ?></span></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

<?php require_once "../../includes/footer.php"; ?>
