<?php

require_once "../../config/config.php";
require_once "../../config/database.php";
require_once "../../helpers/auth.php";
require_once "../../helpers/functions.php";

if(!isAdmin()){
    header("Location: ../../auth/login.php");
    exit;
}

$result = $conn->query("
    SELECT orders.*, cars.merk, cars.tipe, cars.harga, cars.foto, customers.nama
    FROM orders
    JOIN cars ON cars.id=orders.car_id
    JOIN customers ON customers.id=orders.customer_id
    ORDER BY orders.id DESC
");

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Data Pesanan</h1>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Customer</th>
                <th>Mobil</th>
                <th>Harga</th>
                <th>Pembayaran</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no=1;
        while($o=$result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= e($o['nama']) ?></td>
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
