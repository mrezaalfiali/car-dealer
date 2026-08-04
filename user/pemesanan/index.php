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

$stmt = $conn->prepare("
    SELECT orders.*, cars.merk, cars.tipe, cars.harga, cars.foto
    FROM orders
    JOIN cars ON cars.id=orders.car_id
    WHERE orders.customer_id=?
    ORDER BY orders.id DESC
");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$result = $stmt->get_result();

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
?>

<div class="container" style="margin-top:40px;">

    <h1>Pemesanan Saya</h1>

    <table class="table" style="margin-top:20px;">
        <thead>
            <tr>
                <th>No</th>
                <th>Mobil</th>
                <th>Harga</th>
                <th>Pembayaran</th>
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
            <td><?= e($o['merk'].' '.$o['tipe']) ?></td>
            <td><?= rupiah($o['harga']) ?></td>
            <td><?= e($o['payment_method']) ?></td>
            <td><span class="badge"><?= e($o['status']) ?></span></td>
            <td>
                <a href="detail.php?id=<?= $o['id'] ?>">Detail</a>
            </td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

<?php require_once "../../includes/footer.php"; ?>
