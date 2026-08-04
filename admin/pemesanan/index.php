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
    SELECT orders.*, cars.merk, cars.tipe, cars.harga, customers.nama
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
        <h1>Data Pemesanan</h1>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Customer</th>
                <th>Mobil</th>
                <th>Harga</th>
                <th>Metode Bayar</th>
                <th>Status</th>
                <th>Aksi</th>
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
            <td>
                <a href="detail.php?id=<?= $o['id'] ?>">Detail</a>
                |
                <a href="edit.php?id=<?= $o['id'] ?>">Edit</a>
                |
                <a onclick="return confirm('Hapus pesanan ini?')" href="hapus.php?id=<?= $o['id'] ?>">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

<?php require_once "../../includes/footer.php"; ?>
