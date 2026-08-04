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
    SELECT payments.*, customers.nama, cars.merk, cars.tipe
    FROM payments
    JOIN orders ON orders.id=payments.order_id
    JOIN customers ON customers.id=orders.customer_id
    JOIN cars ON cars.id=orders.car_id
    ORDER BY payments.id DESC
");

require_once "../../includes/header.php";
require_once "../../includes/sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Data Pembayaran</h1>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Customer</th>
                <th>Mobil</th>
                <th>Jumlah Bayar</th>
                <th>Tanggal Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $no=1;
        while($p=$result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= e($p['nama']) ?></td>
            <td><?= e($p['merk'].' '.$p['tipe']) ?></td>
            <td><?= rupiah($p['amount']) ?></td>
            <td><?= date('d/m/Y', strtotime($p['payment_date'])) ?></td>
            <td><span class="badge"><?= e($p['status']) ?></span></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

<?php require_once "../../includes/footer.php"; ?>
