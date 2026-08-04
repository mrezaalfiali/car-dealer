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
    SELECT payments.*, cars.merk, cars.tipe
    FROM payments
    JOIN orders ON orders.id=payments.order_id
    JOIN cars ON cars.id=orders.car_id
    WHERE orders.customer_id=?
    ORDER BY payments.id DESC
");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$result = $stmt->get_result();

require_once "../../includes/header.php";
require_once "../../includes/navbar.php";
?>

<div class="container" style="margin-top:40px;">

    <h1>Riwayat Pembayaran</h1>

    <table class="table" style="margin-top:20px;">
        <thead>
            <tr>
                <th>No</th>
                <th>Mobil</th>
                <th>Jumlah Bayar</th>
                <th>Tanggal</th>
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
