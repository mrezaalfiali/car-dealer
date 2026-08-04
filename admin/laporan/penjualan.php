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
    SELECT orders.*, cars.merk, cars.tipe, customers.nama
    FROM orders
    JOIN cars ON cars.id=orders.car_id
    JOIN customers ON customers.id=orders.customer_id
    WHERE orders.status='Selesai'
    ORDER BY orders.id DESC
");

$totalPenjualan = $conn->query("SELECT COALESCE(SUM(cars.harga),0) as total FROM orders JOIN cars ON cars.id=orders.car_id WHERE orders.status='Selesai'")->fetch_assoc()['total'];

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Laporan Penjualan</h1>
    </div>

    <div class="cards" style="margin-bottom:30px;">
        <div class="card">
            <h3>Total Penjualan</h3>
            <h1><?= rupiah($totalPenjualan) ?></h1>
        </div>
        <div class="card">
            <h3>Total Transaksi Selesai</h3>
            <h1><?= $result->num_rows ?></h1>
        </div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Mobil</th>
                <th>Harga</th>
                <th>Pembayaran</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no=1;
        while($o=$result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= date('d/m/Y', strtotime($o['created_at'])) ?></td>
            <td><?= e($o['nama']) ?></td>
            <td><?= e($o['merk'].' '.$o['tipe']) ?></td>
            <td><?= rupiah($o['harga']) ?></td>
            <td><?= e($o['payment_method']) ?></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

<?php require_once "../../includes/footer.php"; ?>
